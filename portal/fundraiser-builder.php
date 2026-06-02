<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Dashboard | Evergrace</title>
<?php include('inc/links.php'); ?>

<?php
// Permission check
if (!userHasPermission($userId, 'Manage CMS', $conn)) {
    echo "<script>window.location='index.php';</script>";
    exit;
}

// --- Load pre-saved data ---
$slug = 'fundraiser';
$stmt = $conn->prepare('SELECT items_json FROM nav_menus WHERE slug=? LIMIT 1');
$stmt->bind_param('s', $slug);
$stmt->execute();
$stmt->bind_result($json);
$found = $stmt->fetch();
$stmt->close();

// Default to safe empty structure if null or invalid
$preloaded = ($found && $json && trim($json) !== '') ? $json : '{"items": []}';
?>

<style>
#builder-wrap { font:14px/1.4 system-ui,Segoe UI,Roboto,Arial; max-width:950px; }

/* 👇 Add this loader styling near your CSS section */
#builder-grid {
  position: relative;
  min-height: 80px;
}
.builder-overlay {
  position: absolute;
  inset: 0;
  background: rgba(255,255,255,0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 5;
  font-size: 15px;
  font-weight: 600;
  color: #333;
}
.builder-overlay .spinner {
  border: 3px solid #ccc;
  border-top: 3px solid #1e88e5;
  border-radius: 50%;
  width: 22px;
  height: 22px;
  margin-right: 8px;
  animation: spin 0.7s linear infinite;
}
@keyframes spin {
  from { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}

.btn{padding:6px 10px;border:1px solid #bbb;background:#f8f8f8;cursor:pointer;border-radius:4px}
.btn-primary{background:#1e88e5;color:#fff;border-color:#1976d2}
.btn-ghost{background:transparent;border:none;color:#1e88e5;cursor:pointer;padding:0 4px}
.fb-card{border:1px solid #ddd;border-radius:6px;background:#fff;margin-bottom:10px}
.fb-card-hd{display:flex;align-items:center;justify-content:space-between;padding:8px;background:#fafafa;border-bottom:1px solid #eee}
.fb-fields{padding:8px;display:flex;flex-wrap:wrap;gap:10px;align-items:center}
.fb-fields select,.fb-fields input[type=text]{padding:6px;border:1px solid #ccc;border-radius:4px;min-width:160px}
.fb-controls{display:flex;gap:8px}
.toggle{appearance:none;width:36px;height:20px;background:#ccc;border-radius:10px;position:relative;cursor:pointer}
.toggle:checked{background:#1e88e5}
.toggle:before{content:'';position:absolute;top:2px;left:2px;width:16px;height:16px;background:#fff;border-radius:50%;transition:.2s}
.toggle:checked:before{left:18px}
.fb-error{color:#c62828;font-weight:600;margin-top:10px}
.fb-type-badge{padding:2px 8px;border-radius:999px;font-size:11px;color:#fff;}
.fb-type-near_me{background:#3b82f6;}
.fb-type-bill_type{background:#f97316;}
.fb-type-lifestyle{background:#22c55e;}
.fb-type-demographic{background:#9333ea;}
</style>
</head>

<body>
<?php include('inc/topbar.php'); ?>

<div class="page-wrapper-img">
  <div class="page-wrapper-img-inner">
    <div class="sidebar-user media">
      <?php if($_SESSION['user']['image']){ ?>
        <img src="assets/images/users/<?php echo $_SESSION['user']['image']; ?>" alt="user" class="rounded-circle img-thumbnail mb-1">
      <?php } else { ?>
        <img src="assets/images/users/user-4.jpg" alt="user" class="rounded-circle img-thumbnail mb-1">
      <?php } ?>
      <span class="online-icon"><i class="mdi mdi-record text-success"></i></span>
      <div class="media-body">
        <h5 class="text-light"><?php echo $_SESSION['user']['fname']." ".$_SESSION['user']['lname']; ?></h5>
        <ul class="list-unstyled list-inline mb-0 mt-2">
          <li class="list-inline-item"><a data-toggle="tooltip" title="Profile" href="edit-user.php?id=<?php echo $_SESSION['user']['id']; ?>"><i class="mdi mdi-account text-light"></i></a></li>
          <li class="list-inline-item"><a data-toggle="tooltip" title="Logout" href="logout.php"><i class="mdi mdi-power text-danger"></i></a></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<div class="page-wrapper">
  <div class="page-wrapper-inner">
    <?php include('inc/left_sidebar.php'); ?>
    <div class="page-content"><div class="container-fluid">
      <div class="card"><div class="card-body">
        <h4 class="header-title mb-3">Fundraiser Page Builder</h4>

        <form id="builder-wrap" method="post">
          <div class="fb-toolbar mb-3">
            <button type="button" class="btn" id="add-near-me">+ Add Near Me</button>
            <button type="button" class="btn" id="add-bill">+ Add Bill Type</button>
            <button type="button" class="btn" id="add-lifestyle">+ Add Lifestyle</button>
            <button type="button" class="btn" id="add-demographic">+ Add Demographic</button>
          </div>

          <div id="builder-grid"></div>

          <div>
            <span id="fb-error" class="fb-error"></span><br>
            <button type="submit" name="update" class="btn btn-primary">Save</button>
          </div>
          <input type="hidden" id="builder_json" name="items_json">
        </form>

      </div></div>
      <?php include('inc/footer.php'); ?>
    </div></div>
  </div>
</div>

<?php include('inc/footer_links.php'); ?>

<script>
window.PRELOADED_ITEMS = <?php echo $preloaded; ?>;

(function ($) {
  let model =
    window.PRELOADED_ITEMS && window.PRELOADED_ITEMS.items
      ? window.PRELOADED_ITEMS
      : { items: [] };

  let cache = {}; // lifestyle cache
  let demographicOptions = [];
  let demographicsReady = false;
  let isLoading = false;

  // ---- Overlay controls ----
  function showOverlay() {
    if (isLoading) return;
    isLoading = true;
    const overlay = $(
      '<div class="builder-overlay"><div class="spinner"></div>Loading Builder…</div>'
    );
    $("#builder-grid").append(overlay);
  }

  function hideOverlay() {
    isLoading = false;
    $("#builder-grid .builder-overlay").fadeOut(200, function () {
      $(this).remove();
    });
  }

  // ---- Prefetch Demographics ----
  async function preloadDemographics() {
    showOverlay();
    try {
      const data = await $.getJSON("fetch_items.php", { type: "Demographic" });
      demographicOptions = Array.isArray(data) ? data : [];
    } catch (e) {
      demographicOptions = [];
    } finally {
      demographicsReady = true;
    }
  }

  // ---- Cached fetch for lifestyle subtypes ----
  function fetchTypeList(type) {
    return new Promise((resolve) => {
      if (cache[type]) return resolve(cache[type]);
      $.getJSON("fetch_items.php", { type })
        .done((data) => {
          cache[type] = Array.isArray(data) ? data : [];
          resolve(cache[type]);
        })
        .fail(() => resolve([]));
    });
  }

  // ---- Render builder ----
  async function render() {
    showOverlay(); // show until ALL items render

    const $wrap = $("#builder-grid").empty();
    const renderPromises = [];

    model.items.forEach((item, idx) => {
      const $card = $('<div class="fb-card" data-idx="' + idx + '"></div>');
      const $hd = $('<div class="fb-card-hd"></div>')
        .append(
          '<div><span class="fb-type-badge fb-type-' +
            item.type +
            '">' +
            item.type.replace("_", " ").toUpperCase() +
            "</span></div>"
        )
        .append(
          '<div class="fb-controls">' +
            '<button type="button" class="btn-ghost up">▲</button>' +
            '<button type="button" class="btn-ghost down">▼</button>' +
            '<button type="button" class="btn-ghost del">Remove</button>' +
            "</div>"
        );

      const $fields = $('<div class="fb-fields"></div>');
      $fields.append(
        '<label>Active <input type="checkbox" class="toggle active" ' +
          (item.active ? "checked" : "") +
          "></label>"
      );

      // ---------- BILL TYPE ----------
      if (item.type === "bill_type") {
        const $sel = $(
          '<select class="bill-select"><option value="">-- Select Bill Type --</option><option>Memorial</option><option>Medicine</option></select>'
        );
        $sel.val(item.selected || "");
        $fields.append("<label>Bill Type:</label>").append($sel);
        $sel.on("change", function () {
          item.selected = $(this).val();
          updateJSON();
        });
      }

      // ---------- LIFESTYLE ----------
      if (item.type === "lifestyle") {
        const $sub = $(
          '<select class="sub-type"><option value="">-- Select Sub Type --</option><option>Religion</option><option>University</option><option>Interests</option></select>'
        );
        const $sel2 = $('<select class="db-item"><option value="">-- Select Item --</option></select>');
        $sub.val(item.sub_type || "");
        $fields.append("<label>Sub Type:</label>").append($sub);
        $fields.append("<label>Item:</label>").append($sel2);

        const p = (async () => {
          if (item.sub_type) {
            const list = await fetchTypeList(item.sub_type);
            $sel2.empty().append('<option value="">-- Select Item --</option>');
            list.forEach((it) =>
              $sel2.append('<option value="' + it.name + '">' + it.name + "</option>")
            );
            if (item.selected_value) $sel2.val(item.selected_value);
          }
        })();
        renderPromises.push(p);

        $sub.on("change", async function () {
          item.sub_type = $(this).val();
          item.selected_value = "";
          const list = await fetchTypeList(item.sub_type);
          $sel2.empty().append('<option value="">-- Select Item --</option>');
          list.forEach((it) =>
            $sel2.append('<option value="' + it.name + '">' + it.name + "</option>")
          );
          updateJSON();
        });

        $sel2.on("change", function () {
          item.selected_value = $(this).val();
          updateJSON();
        });
      }

      // ---------- DEMOGRAPHIC ----------
      if (item.type === "demographic") {
        const $sel = $(
          '<select class="demo-select"><option value="">-- Select Demographic --</option></select>'
        );

        const p = (async () => {
          // Wait until demographics are ready
          while (!demographicsReady) await new Promise((r) => setTimeout(r, 100));
          if (demographicOptions.length > 0) {
            demographicOptions.forEach((opt) =>
              $sel.append('<option value="' + opt.name + '">' + opt.name + "</option>")
            );
            if (item.selected) $sel.val(item.selected);
          } else {
            $sel.prop("disabled", true).append("<option>No options found</option>");
          }
        })();
        renderPromises.push(p);

        $fields.append("<label>Demographic:</label>").append($sel);
        $sel.on("change", function () {
          item.selected = $(this).val();
          updateJSON();
        });
      }

      $card.append($hd, $fields);
      $wrap.append($card);
    });

    // Wait until all async dropdowns finish rendering
    await Promise.all(renderPromises);

    updateJSON();
    hideOverlay(); // ✅ hide only after all items done
  }

  // ---- Sync model to JSON ----
  function updateJSON() {
    $("#builder-grid .fb-card").each(function () {
      const idx = +$(this).attr("data-idx");
      const item = model.items[idx];
      item.active = $(this).find(".active").prop("checked");
      if (item.type === "bill_type")
        item.selected = $(this).find(".bill-select").val();
      if (item.type === "lifestyle") {
        item.sub_type = $(this).find(".sub-type").val();
        item.selected_value = $(this).find(".db-item").val();
      }
      if (item.type === "demographic")
        item.selected = $(this).find(".demo-select").val();
    });
    $("#builder_json").val(JSON.stringify(model, null, 2));
  }

  // ---- Validation ----
  function validate() {
    const nearCount = model.items.filter((it) => it.type === "near_me").length;
    if (nearCount > 1) return "Only one Near Me item allowed.";
    return null;
  }

  // ---- Toolbar ----
  $("#add-near-me").click(function () {
    if (model.items.some((it) => it.type === "near_me"))
      return $("#fb-error").text("Only one Near Me allowed.");
    model.items.push({ type: "near_me", active: true });
    render();
  });
  $("#add-bill").click(function () {
    model.items.push({ type: "bill_type", active: true });
    render();
  });
  $("#add-lifestyle").click(function () {
    model.items.push({ type: "lifestyle", active: true });
    render();
  });
  $("#add-demographic").click(function () {
    model.items.push({ type: "demographic", active: true });
    render();
  });

  // ---- Controls ----
  $("#builder-grid").on("click", ".del", function () {
    const idx = $(this).closest(".fb-card").data("idx");
    model.items.splice(idx, 1);
    render();
  });
  $("#builder-grid").on("click", ".up", function () {
    const i = $(this).closest(".fb-card").data("idx");
    if (i > 0) [model.items[i - 1], model.items[i]] = [model.items[i], model.items[i - 1]];
    render();
  });
  $("#builder-grid").on("click", ".down", function () {
    const i = $(this).closest(".fb-card").data("idx");
    if (i < model.items.length - 1)
      [model.items[i + 1], model.items[i]] = [model.items[i], model.items[i + 1]];
    render();
  });

  // ---- Submit ----
  $("#builder-wrap").on("submit", function (e) {
    updateJSON();
    const err = validate();
    if (err) {
      e.preventDefault();
      $("#fb-error").text(err);
    }
  });

  // ---- Initialize ----
  (async function init() {
    await preloadDemographics();
    await render();
  })();
})(jQuery);
</script>

<!-- <script>
window.PRELOADED_ITEMS = <?php echo $preloaded; ?>;

(function ($) {
  let model =
    window.PRELOADED_ITEMS && window.PRELOADED_ITEMS.items
      ? window.PRELOADED_ITEMS
      : { items: [] };

  let cache = {}; // lifestyle type cache
  let demographicOptions = []; // demographic cache
  let demographicsReady = false;

  // ---- Fetch Demographics FIRST before initial render ----
  function preloadDemographics() {
    return $.getJSON("fetch_items.php", { type: "Demographic" })
      .then((data) => {
        demographicOptions = Array.isArray(data) ? data : [];
        demographicsReady = true;
      })
      .catch(() => {
        demographicOptions = [];
        demographicsReady = true;
      });
  }

  // ---- Fetch with caching for lifestyle subtypes ----
  function fetchTypeList(type) {
    return new Promise((resolve) => {
      if (cache[type]) return resolve(cache[type]);
      $.getJSON("fetch_items.php", { type })
        .done((data) => {
          cache[type] = Array.isArray(data) ? data : [];
          resolve(cache[type]);
        })
        .fail(() => resolve([]));
    });
  }

  // ---- Render everything based on model ----
  async function render() {
    const $wrap = $("#builder-grid").empty();

    for (let idx = 0; idx < model.items.length; idx++) {
      const item = model.items[idx];
      const $card = $('<div class="fb-card" data-idx="' + idx + '"></div>');
      const $hd = $('<div class="fb-card-hd"></div>')
        .append(
          '<div><span class="fb-type-badge fb-type-' +
            item.type +
            '">' +
            item.type.replace("_", " ").toUpperCase() +
            "</span></div>"
        )
        .append(
          '<div class="fb-controls">' +
            '<button type="button" class="btn-ghost up">▲</button>' +
            '<button type="button" class="btn-ghost down">▼</button>' +
            '<button type="button" class="btn-ghost del">Remove</button>' +
            "</div>"
        );

      const $fields = $('<div class="fb-fields"></div>');
      $fields.append(
        '<label>Active <input type="checkbox" class="toggle active" ' +
          (item.active ? "checked" : "") +
          "></label>"
      );

      // ---------------- BILL TYPE ----------------
      if (item.type === "bill_type") {
        const $sel = $(
          '<select class="bill-select"><option value="">-- Select Bill Type --</option><option>Memorial</option><option>Medicine</option></select>'
        );
        $sel.val(item.selected || "");
        $fields
          .append("<label>Bill Type:</label>")
          .append($sel)
          .on("change", ".bill-select", function () {
            item.selected = $(this).val();
            updateJSON();
          });
      }

      // ---------------- LIFESTYLE ----------------
      if (item.type === "lifestyle") {
        const $sub = $(
          '<select class="sub-type"><option value="">-- Select Sub Type --</option><option>Religion</option><option>University</option><option>Interests</option></select>'
        );
        const $sel2 = $('<select class="db-item"><option value="">-- Select Item --</option></select>');
        $sub.val(item.sub_type || "");
        $fields.append("<label>Sub Type:</label>").append($sub);
        $fields.append("<label>Item:</label>").append($sel2);

        // --- Fill lifestyle items based on subtype ---
        async function fillLifestyleOptions(selectedType, selectedValue) {
          if (!selectedType) {
            $sel2.html('<option value="">-- Select Item --</option>');
            return;
          }
          const list = await fetchTypeList(selectedType);
          $sel2.empty().append('<option value="">-- Select Item --</option>');
          list.forEach((it) => {
            $sel2.append(
              '<option value="' + it.name + '">' + it.name + "</option>"
            );
          });
          if (selectedValue) $sel2.val(selectedValue);
        }

        // Restore saved sub_type and selected_value in edit mode
        if (item.sub_type) {
          await fillLifestyleOptions(item.sub_type, item.selected_value);
        }

        // Change subtype -> reload only this one
        $sub.on("change", async function () {
          item.sub_type = $(this).val();
          item.selected_value = "";
          await fillLifestyleOptions(item.sub_type, "");
          updateJSON();
        });

        // Change item -> update selected_value
        $sel2.on("change", function () {
          item.selected_value = $(this).val();
          updateJSON();
        });
      }

      // ---------------- DEMOGRAPHIC ----------------
      if (item.type === "demographic") {
        const $sel = $(
          '<select class="demo-select"><option value="">-- Select Demographic --</option></select>'
        );

        if (demographicsReady && demographicOptions.length > 0) {
          demographicOptions.forEach((opt) =>
            $sel.append(
              '<option value="' + opt.name + '">' + opt.name + "</option>"
            )
          );
          if (item.selected) $sel.val(item.selected);
        } else {
          // fallback until demographics load
          $sel.prop("disabled", true).append("<option>Loading…</option>");
        }

        $fields
          .append("<label>Demographic:</label>")
          .append($sel)
          .on("change", ".demo-select", function () {
            item.selected = $(this).val();
            updateJSON();
          });
      }

      $card.append($hd, $fields);
      $wrap.append($card);
    }

    updateJSON();
  }

  // ---- Update model from DOM ----
  function updateJSON() {
    $("#builder-grid .fb-card").each(function () {
      const idx = +$(this).attr("data-idx");
      const item = model.items[idx];
      item.active = $(this).find(".active").prop("checked");
      if (item.type === "bill_type")
        item.selected = $(this).find(".bill-select").val();
      if (item.type === "lifestyle") {
        item.sub_type = $(this).find(".sub-type").val();
        item.selected_value = $(this).find(".db-item").val();
      }
      if (item.type === "demographic")
        item.selected = $(this).find(".demo-select").val();
    });
    $("#builder_json").val(JSON.stringify(model, null, 2));
  }

  // ---- Validation ----
  function validate() {
    const nearCount = model.items.filter((it) => it.type === "near_me").length;
    if (nearCount > 1) return "Only one Near Me item allowed.";
    return null;
  }

  // ---- Toolbar ----
  $("#add-near-me").click(function () {
    if (model.items.some((it) => it.type === "near_me"))
      return $("#fb-error").text("Only one Near Me allowed.");
    model.items.push({ type: "near_me", active: true });
    render();
  });
  $("#add-bill").click(function () {
    model.items.push({ type: "bill_type", active: true });
    render();
  });
  $("#add-lifestyle").click(function () {
    model.items.push({ type: "lifestyle", active: true });
    render();
  });
  $("#add-demographic").click(function () {
    model.items.push({ type: "demographic", active: true });
    render();
  });

  // ---- Card controls ----
  $("#builder-grid").on("click", ".del", function () {
    const idx = $(this).closest(".fb-card").data("idx");
    model.items.splice(idx, 1);
    render();
  });
  $("#builder-grid").on("click", ".up", function () {
    const i = $(this).closest(".fb-card").data("idx");
    if (i > 0) [model.items[i - 1], model.items[i]] = [model.items[i], model.items[i - 1]];
    render();
  });
  $("#builder-grid").on("click", ".down", function () {
    const i = $(this).closest(".fb-card").data("idx");
    if (i < model.items.length - 1)
      [model.items[i + 1], model.items[i]] = [model.items[i], model.items[i + 1]];
    render();
  });

  // ---- Submit ----
  $("#builder-wrap").on("submit", function (e) {
    updateJSON();
    const err = validate();
    if (err) {
      e.preventDefault();
      $("#fb-error").text(err);
    }
  });

  // ---- Initial flow ----
  preloadDemographics().then(() => render());
})(jQuery);
</script> -->

<?php
// ---------- SAVE HANDLER ----------
if(isset($_POST['update'])){
  $slug='fundraiser';
  $json=trim($_POST['items_json']);
  if($json==='') $json='{"items": []}';
  $sql="INSERT INTO nav_menus (slug,items_json) VALUES (?,?) 
        ON DUPLICATE KEY UPDATE items_json=VALUES(items_json)";
  $stmt=$conn->prepare($sql);
  $stmt->bind_param('ss',$slug,$json);
  $stmt->execute();
  $stmt->close();
  echo "<script>window.location='?saved=true';</script>";
  exit;
}
?>
</body>
</html>
