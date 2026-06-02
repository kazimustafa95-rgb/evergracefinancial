<style>
    .left-sidenav-menu li > a i{
        text-align: center;
    }
    .left-sidenav-menu .fas{
        font-size: 15px;
    }
    .left-sidenav-menu li > a{
        text-decoration: none !important;
    }
    /* Ensure active item is visually distinct even after redirect */
    .left-sidenav-menu a.active,
    .left-sidenav-menu li.active > a,
    .left-sidenav-menu li.mm-active > a{
        font-weight: 600;
    }
</style>


                <div class="left-sidenav">
                    
                    <ul class="metismenu left-sidenav-menu" id="side-nav">

                        <li class="menu-title">Main</li>

                        <li>
                            <a href="index.php">
                                <i class="mdi mdi-monitor"></i>
                                <span>Dashboard</span>
                            </a>

                        </li>
                      
                        <?php
                            if (userHasPermission($userId, 'Add Users', $conn) || userHasPermission($userId, 'View Users', $conn)) {
                                
                                ?>
                                <li>
                                    <a href="javascript: void(0);"><i class="mdi mdi-apps"></i><span>Accounts</span><span class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                                    <ul class="nav-second-level" aria-expanded="false">
                                              <?php
                                        
                                          if (userHasPermission($userId, 'View Team', $conn)){
                                              ?>
                                                    <li>
                                                        <a href="javascript: void(0);"><span>Teams</span><span class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                                                        <ul class="nav-second-level" aria-expanded="false">
                                                            <li><a href="view-team.php"><span>View Team</span></a></li>
                                                               <?php
                                                               if (userHasPermission($userId, 'Team Health', $conn)){
                                                                   ?>
                                                                   
                                                                            <li><a href="team-health.php"><span>Team Health</span></a></li>
                                                                   <?php
                                                               }
                                                            
                                                            ?>
                                                         
                                                        </ul>
                                                    </li>
                                              <?php
                                          }
                                        ?>
                                               <?php
                                        
                                          if (userHasPermission($userId, 'View Users', $conn)){
                                              ?>
                                                    <li>
                                                        <a href="javascript: void(0);"><span>Users</span><span class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                                                        <ul class="nav-second-level" aria-expanded="false">
                                                            <li><a href="users.php"><span>View Users</span></a></li>
                                                            <?php
                                                               if (userHasPermission($userId, 'User Health', $conn)){
                                                                   ?>
                                                                   
                                                                           <li><a href="users-health.php"><span>Users Health</span></a></li>
                                                                   <?php
                                                               }
                                                            
                                                            ?>
                                                     
                                                        </ul>
                                                    </li>
                                              <?php
                                          }
                                        ?>
                                        
                                 
                                        <?php
                                        
                                          if (userHasPermission($userId, 'Add Users', $conn)){
                                              ?>
                                              <li><a href="user-add.php"><span>Add Users / Teammate</span></a></li> 
                                              <?php
                                          }
                                        ?>
                                           <?php
                                        
                                          if (userHasPermission($userId, 'View Deleted Users', $conn)){
                                              ?>
                                              <li><a href="deleted_users.php"><span>Deleted Users / Teammate</span></a></li> 
                                              <?php
                                          }
                                        ?>
                                        
                                    </ul>
                                </li>
                                <?php
                                
                            }
                            
                        ?>
                    
                       <?php
                                    
                            if (userHasPermission($userId, 'View Fundraisers', $conn) || userHasPermission($userId, 'View Assigned Fundaraisers', $conn)){
                                ?>
                                <li>
                                    <a href="javascript: void(0);"><i class="mdi mdi-apps"></i><span>Fundraisers</span><span class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                                    <ul class="nav-second-level" aria-expanded="false">
                                               <?php
                                        
                                          if (userHasPermission($userId, 'See All Fundraiser', $conn)){
                                              ?>
                                                  <li><a href="fundraisers_all.php"><span>All</span></a></li>
                                              <?php
                                          }
                                        ?>
                                              <?php
                                        
                                          if (userHasPermission($userId, 'See Assign Fundraisers', $conn)){
                                              ?>
                                                 <li><a href="unassigned_fundraisers.php"><span>Assign</span></a></li>
                                              <?php
                                          }
                                        ?>
                                  
                                              <?php
                                        
                                          if (userHasPermission($userId, 'See Need Review Fundraisers', $conn)){
                                              ?>
                                                <li><a href="need-review-fundraisers.php"><span>Needs Review</span></a></li>
                                              <?php
                                          }
                                        ?>
                                  
                                              <?php
                                        
                                          if (userHasPermission($userId, 'See Under Review Fundraisers', $conn)){
                                              ?>
                                                <li><a href="under_review_fundraisers.php"><span>Under Review</span></a></li>
                                              <?php
                                          }
                                        ?>
                                  
                                              <?php
                                        
                                          if (userHasPermission($userId, 'See Requested Info Fundraisers', $conn)){
                                              ?>
                                                      <li><a href="requested_info_fundraisers.php"><span>Requested Info</span></a></li>
                                              <?php
                                          }
                                        ?>
                                  
                                              <?php
                                        
                                          if (userHasPermission($userId, 'See Rejected Fundraisers', $conn)){
                                              ?>
                                                   <li><a href="rejected_fundraisers.php"><span>Rejected Fundraisers</span></a></li> 
                                              <?php
                                          }
                                        ?>
                                  
                                              <?php
                                        
                                          if (userHasPermission($userId, 'See Accepted Fundraisers', $conn)){
                                              ?>
                                                 <li><a href="accepted_fundraiser.php"><span>Accepted Fundraisers</span></a></li>
                                              <?php
                                          }
                                        ?>
                                  
                                              <?php
                                        
                                          if (userHasPermission($userId, 'See Completed Fundraisers', $conn)){
                                              ?>
                                                  <li><a href="unverified_fundraisers.php"><span>Completed Fundraisers</span></a></li> 
                                              <?php
                                          }
                                        ?>
                                  
                                                  <?php
                                        
                                          if (userHasPermission($userId, 'See Cancelled Fundraisers', $conn)){
                                              ?>
                                                <li><a href="canceled_fundraisers.php"><span>Canceled Fundraisers</span></a></li>
                                              <?php
                                          }
                                        ?>
                                       
                                        <?php
                                        
                                          if (userHasPermission($userId, 'See Paid Fundraisers', $conn)){
                                              ?>
                                                   <li><a href="paid-fundraisers.php"><span>Paid Fundraisers</span></a></li>
                                                   <li><a href="live-fundraisers.php"><span>Live Fundraisers</span></a></li>
                                              <?php
                                          }
                                        ?>
                                       
                                    
                           
                                       
                                        
                                       
                              
                                       
                                    
                                    </ul>
                                </li>
                                <?php
                            }
                        ?>
     
                        <li>
                            <a href="inbox.php" aria-expanded="false">
                                <i class="mdi mdi-email-mark-as-unread"></i>
                                <span>Messages</span>
                            </a>
                        </li>
                        
                        <?php
                            if (userHasPermission($userId, 'View Lenders', $conn)){
                                ?>
                                <li>
                                    <a href="javascript: void(0);"><i class="mdi mdi-apps"></i><span>Creditors</span><span class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                                    <ul class="nav-second-level" aria-expanded="false">
                                        <li><a href="lenders.php"><span>All (Verified)</span></a></li>
                                        <li><a href="pending_lenders.php"><span>Pending</span></a></li>
                                        <li><a href="rejected-landers.php"><span>Rejected</span></a></li>
                                        <li><a href="verification_medical.php"><span>Medical</span></a></li>
                                        <li><a href="verification_living_expanses.php"><span>Living Expanses</span></a></li>
                                        <li><a href="Verification_memorial.php"><span>Memorial</span></a></li>
                                        <li><a href="verification_schooling.php"><span>Schooling</span></a></li>
                                        <li><a href="creditor_data.php"><span>Creditor Data</span></a></li>
                                    </ul>
                                </li>
                                <?php
                            }
                        ?>
                        <?php
                            if (userHasPermission($userId, 'View Lenders', $conn)){
                                ?>
                                <li>
                                    <a href="javascript: void(0);"><i class="mdi mdi-apps"></i><span>Organizations</span><span class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                                    <ul class="nav-second-level" aria-expanded="false">
                                        <li><a href="organizations.php?status=approved"><span>All (Verified)</span></a></li>
                                        <li><a href="organizations.php?status=pending"><span>Pending</span></a></li>
                                        <li><a href="organizations.php?status=rejected"><span>Rejected</span></a></li>
                                        <li><a href="#"><span>Organization Data</span></a></li>
                                    </ul>
                                </li>
                                <?php
                            }
                        ?>
                          <?php
                            if (userHasPermission($userId, 'Manage SEO', $conn)){
                                ?>
                                <li>
                                    <a href="javascript: void(0);"><i class="mdi mdi-apps"></i><span>Manage SEO</span><span class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                                    <ul class="nav-second-level" aria-expanded="false">
                                        <li><a href="home.php"><span>Home</span></a></li>
                                        <li><a href="view-fundraisers.php"><span>View Fundraisers</span></a></li>
                                        <li><a href="tips-for-donors-seo.php"><span>Tips For Donors</span></a></li>
                                        <li><a href="seo_sign_up.php"><span>Sign Up</span></a></li>
                                        <li><a href="seo_start_a_fundraiser.php"><span>Start a Fundraiser</span></a></li>
                                        <li><a href="seo_faq.php"><span>Fundraiser FAQ</span></a></li>
                                        <li><a href="seo_how_it_works.php"><span>How It Works</span></a></li>
                                        <li><a href="seo_donate_now.php"><span>Donate Now</span></a></li>
                                        <li><a href="seo_protecting_donors.php"><span>Protecting Donors</span></a></li>
                                        <li><a href="seo_bills_we_cover.php"><span>Bills We Cover</span></a></li>
                                        <li><a href="seo_fundraising_checklist.php"><span>Fundraising checklist</span></a></li>
                                        <li><a href="seo_why_evergrace.php"><span>Why EverGrace</span></a></li>
                                        <li><a href="seo_evergracemission.php"><span>EverGraceMission.org (nonprofit)</span></a></li>
                                    </ul>
                                </li>
                                <?php
                            }
                        ?>
                            <li>
                                <a href="../donee.php?type=admin">
                                    <i class="mdi mdi mdi-apps"></i>
                                    <span>Create Fundraiser</span>
                                </a>
                            </li>
                        <?php
                            if (userHasPermission($userId, 'View Comments & Queries', $conn)){
                                ?>
                                    <li>
                                        <a href="comments_and_queries.php">
                                            <i class="mdi mdi-email-mark-as-unread"></i>
                                            <span>Comments & Queries</span>
                                        </a>
                                    </li>
                                <?php
                            }
                                    
                            if (userHasPermission($userId, 'View Prayers', $conn)){
                                ?>
                                  <li class="d-none">
                                        <a href="prayers.php">
                                            <i class="fas fa-hands"></i>
                                            <span>Prayers</span>
                                        </a>
                                    </li>
                                <?php
                            }
                                    
                            if (userHasPermission($userId, 'View Donations', $conn)){
                                ?>
                                <li>
                                    <a href="donations.php">
                                        <i class="fas fa-hands-helping"></i>
                                        <span>Donations</span>
                                    </a>
                                </li>
                                <?php
                            }

                            if (userHasPermission($userId, 'View Tips', $conn)){
                                ?>
                                   
                            <li>
                                <a href="tips.php">
                                    <i class="fas fa-money-bill"></i>
                                    <span>Tips</span>
                                </a>
                            </li>
                                <?php
                            }

                            if (userHasPermission($userId, 'Manage CMS', $conn)){
                                ?>
                                   
                                <li>
                                    <a href="javascript: void(0);"><i class="mdi mdi-apps"></i><span>Website CMS</span><span class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                                    <ul class="nav-second-level" aria-expanded="false">
                                        <li><a href="avatars.php"><span>Avatars</span></a></li>
                                        <li><a href="states.php"><span>States</span></a></li>
                                        <li><a href="bill-priority.php"><span>Bill-Type</span></a></li>
                                        <li><a href="organizations.php"><span>Organizations</span></a></li>
                                        <li><a href="demographic.php"><span>Demographics</span></a></li>
                                       
                                       
                                        
                                        <li>
                                        <a href="javascript: void(0);"><span>Lifestyle</span><span class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                                        <ul class="nav-second-level" aria-expanded="false">
                                            <li><a href="religions.php"><span>Religions</span></a></li>
                                        <li><a href="interests.php"><span>Interests</span></a></li>
                                         <li><a href="university.php"><span>Universities</span></a></li>
                                            
                                            </ul>
                                        </li>

                                        <li><a href="menu-builder.php"><span>Main Menu</span></a></li>
                                        <li><a href="footer-builder.php"><span>Footer Menu</span></a></li>
                                        <li><a href="fundraiser-builder.php"><span>Update Fundraiser Page (other categories)</span></a></li>

                                        <li><a href="home_page.php"><span>Home Page</span></a></li>
                                        <li><a href="content_faqs.php"><span>Website FAQs</span></a></li>
                                        <li><a href="content_tos.php"><span>Terms Of Services</span></a></li>
                                        <li><a href="content_privacy_notice.php"><span>Privacy Notice</span></a></li>
                                        <li><a href="content_cookie_policy.php"><span>Cookie Policy</span></a></li>
                                        <li><a href="content_hipaa_compliance.php"><span>HIPAA Compliance</span></a></li>
                                        <li><a href="form_signature_page.php"><span>Content Signature Page</span></a></li>
                                        <li><a href="content_how_it_works.php"><span>How it Works</span></a></li>
                                        <li><a href="content_tips_for_donors.php"><span>Tips For Donors</span></a></li>
                                        <li><a href="content_how_we_protect_donors.php"><span>content how we protect donors</span></a></li>
                                        <li><a href="content_nonprofit_partner.php"><span>Non Profit Partner</span></a></li>
                                        <li><a href="content_why_evergrace.php"><span>Why Evergrace</span></a></li>
                                        <li><a href="content_bills_we_cover.php"><span>Bills We Cover</span></a></li>
                                        <li><a href="content_fundraising_checklist.php"><span>Fundraising Checklist</span></a></li>
                                        <li><a href="content_helpful_tips_for_donors.php"><span>Helpful Tips for Donors</span></a></li>
                                        <li><a href="content_simple_and_transparent_pricing.php"><span>Simple and Transparent Pricing</span></a></li>
                                        <li><a href="content_fundraiser_form_steps.php"><span>Fundraiser Form Steps</span></a></li>
                                        <li><a href="content_cta_section.php"><span>CTA Section</span></a></li>
                                        <li><a href="content_completed_fundraisers.php"><span>Show/Hide Completed Fundraisers</span></a></li>
                                    </ul>
                                </li>
                                <?php
                            }

                                                       if (userHasPermission($userId, 'Manage Permissions', $conn)){
                                ?>
                                <li>
                                    <a href="javascript: void(0);"><i class="mdi mdi-apps"></i><span>Roles & Permissions</span><span class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                                    <ul class="nav-second-level" aria-expanded="false">
                                        <li><a href="roles.php"><span>Roles</span></a></li>
                                        <li><a href="permissions.php"><span>Permissions</span></a></li>
                                        <li><a href="contact-us.php"><span>Contact</span></a></li>
                                    </ul>
                                </li>
                                <?php
                            }

                            // ✅ ADD CONTACT MENU ITEM HERE
                            if (userHasPermission($userId, 'Submit Contact', $conn)) {
                                ?>
                                <li>
                                    <a href="contact-us.php">
                                        <i class="mdi mdi-email-outline"></i>
                                        <span>Contact</span>
                                    </a>
                                </li>
                                <?php
                            }
                        ?>
                    </ul>

                    <script>
                        (function () {
                            var nav = document.getElementById('side-nav');
                            if (!nav || typeof URL === 'undefined') return;

                            var currentUrl;
                            try {
                                currentUrl = new URL(window.location.href);
                            } catch (e) {
                                return;
                            }

                            function normalizeRouteName(name) {
                                name = (name || '').toLowerCase();
                                if (!name) return '';
                                if (name.slice(-4) === '.php') return name.slice(0, -4);
                                return name;
                            }

                            var currentFileRaw = (currentUrl.pathname.split('/').pop() || '').toLowerCase();
                            var currentFile = normalizeRouteName(currentFileRaw);
                            if (!currentFile) return;

                            function isValidHref(href) {
                                if (!href) return false;
                                href = String(href).trim();
                                if (!href || href === '#' || href.indexOf('#') === 0) return false;
                                var lower = href.toLowerCase();
                                if (lower.indexOf('javascript:') === 0) return false;
                                if (lower.indexOf('mailto:') === 0) return false;
                                if (lower.indexOf('tel:') === 0) return false;
                                return true;
                            }

                            var links = nav.querySelectorAll('a[href]');
                            var bestLink = null;
                            var bestScore = -1;

                            for (var i = 0; i < links.length; i++) {
                                var link = links[i];
                                var href = link.getAttribute('href');
                                if (!isValidHref(href)) continue;

                                var linkUrl;
                                try {
                                    linkUrl = new URL(href, currentUrl);
                                } catch (e) {
                                    continue;
                                }

                                var linkFileRaw = (linkUrl.pathname.split('/').pop() || '').toLowerCase();
                                var linkFile = normalizeRouteName(linkFileRaw);
                                if (!linkFile || linkFile !== currentFile) continue;

                                // If the menu href contains query params, require them all to match.
                                var score = 1;
                                var params = linkUrl.searchParams;
                                var paramsIter = params.entries();
                                var entry = paramsIter.next();
                                var mismatch = false;
                                while (!entry.done) {
                                    var key = entry.value[0];
                                    var value = entry.value[1];
                                    if (currentUrl.searchParams.get(key) !== value) {
                                        mismatch = true;
                                        break;
                                    }
                                    score++;
                                    entry = paramsIter.next();
                                }
                                if (mismatch) continue;

                                if (score > bestScore) {
                                    bestScore = score;
                                    bestLink = link;
                                }
                            }

                            if (!bestLink) return;

                            // Mark the actual link as active.
                            bestLink.classList.add('active');

                            // Walk up the tree and open parent menus for MetisMenu v2/v3.
                            var li = bestLink.closest ? bestLink.closest('li') : null;
                            while (li && nav.contains(li)) {
                                li.classList.add('active', 'mm-active');

                                var parentUl = li.parentElement;
                                if (!parentUl || parentUl === nav || parentUl.tagName !== 'UL') break;

                                parentUl.classList.add('collapse', 'in', 'mm-collapse', 'mm-show');
                                parentUl.setAttribute('aria-expanded', 'true');

                                var parentLi = parentUl.closest ? parentUl.closest('li') : null;
                                if (!parentLi || !nav.contains(parentLi)) break;

                                // Set aria-expanded on the parent trigger <a> (the direct child of the parent <li>).
                                for (var c = 0; c < parentLi.children.length; c++) {
                                    var child = parentLi.children[c];
                                    if (child && child.tagName === 'A') {
                                        child.setAttribute('aria-expanded', 'true');
                                        child.classList.add('active');
                                        break;
                                    }
                                }

                                li = parentLi;
                            }
                        })();
                    </script>
                </div>
