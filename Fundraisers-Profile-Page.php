<?php session_start(); ?>
<html>

<head>
    <title>Ever Grace</title>
    <?php $admin_page="0"; include('inc/links.php'); ?>
</head>


<style>
    .bg_color_how_it_work {
        background-color: white;
    }

    .bg_color_fundraisers {
        background-color: #C1D0D1;

    }

    .Fundraisers-Profile-Page {
        padding: 40px 0px;
        background: #f6d7b050;
    }

    .Fundraisers-Profile-Page_bg_ {
        border-radius: 70px;
        background: #FFFBF7;
        box-shadow: 0px 5.753px 18.411px -3.452px rgba(0, 0, 0, 0.20);
        padding: 50px 30px 30px 40px;

    }

    .fundraisseer_img {
        width: 676px;
        height: 457px;
        flex-shrink: 0;
        border-radius: 10px;

    }

    .Fundraisers-Profile-Page_p {
        color: #000;
        font-family: var(--font4);
        font-size: 38px;
        font-style: normal;
        font-weight: 400;
        line-height: 35px;
        /* 85.366% */
        text-transform: capitalize;
        margin-bottom: 30px;
    }

    .see_more_btn {

        color: #4270C1;
        font-family: var(--font4);
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 20px;
        /* 125% */
    }

    .see_more_btn a {
        text-decoration: none;
        color: #4270C1;
        font-family: var(--font-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 20px;
        /* 125% */
    }


    .dash:before,
    .dash:after {
        background: #3c6e71;
        content: "";
        display: inline-block;
        height: 1px;
        position: relative;
        vertical-align: middle;
        width: 50%;
    }

    .fundraiser_profile_para {
        /* overflow: hidden; */
        color: #353535;
        /* text-overflow: ellipsis; */
        /* white-space: nowrap; */
        font-family: var(--font-family);
        font-size: 16.271px;
        font-style: normal;
        font-weight: 400;
        line-height: 24.407px;
        /* 150% */
        text-transform: capitalize;
    }

    .fundraiser_plus {
        overflow: hidden;
        color: #353535;
        text-overflow: ellipsis;
        font-family: var(--font-family);
        font-size: 16.271px;
        font-style: normal;
        font-weight: 400;
        line-height: 24.407px;
        /* 150% */
        text-transform: capitalize;
    }

    .show_yor_support_text {
        color: var(--www-gofundme-com-mine-shaft, #252525);

        /* www.gofundme.com/Semantic/Label */
        font-family: var(--third-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
        /* 150% */
    }

    .Show_your_support_btn {
        text-align: left;
    }

    .Show_your_support_btn a {
        border-radius: 50px;
        padding: 12px 68px;
        background: #284B63;
        font-family: var(--font-family);
        font-weight: 600;
        font-size: 20px;
        text-align: center;
        color: #FFF;
        text-decoration: none;
        margin: 0px 10px;
        border: 2px solid #284b63;
    }

    .fundriaser_organizer_h3 {
        color: #000;

        /* www.gofundme.com/Semantic/Heading 2 */
        font-family: var(--third-family);
        font-size: 23.438px;
        font-style: normal;
        font-weight: 700;
        line-height: 28.8px
            /* 122.88% */
    }

    .Organizer_p {
        color: #252525;
        font-family: var(--third-family);
        font-size: 14px;
        font-style: normal;
        font-weight: 700;
        line-height: 21px;
        /* 150% */
        text-transform: lowercase;
    }

    .Ashley_para {
        color: #252525;
        font-family: var(--font-family);
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: 21px;
        /* 150% */
    }

    .Gabby_Johnson {
        color: #252525;
        font-family: var(--third-family);
        font-size: 18px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
        /* 133.333% */
    }

    .Contact_support_btn a {
        border-radius: 50px;
        padding: 10px 48px;
        /* background: #284B63; */
        border: 1px solid #3C6E71;
        font-family: var(--font-family);
        font-weight: 600;
        font-size: 20px;
        text-align: center;
        color: #3C6E71;
        text-decoration: none;
        margin: 0px 10px;
    }

    .please_donate {
        color: #000;
        font-family: var(--third-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
        /* 150% */
    }

    .fundraiser_profile_sticky_sidebar {
        border-radius: 13.808px;
        background: #FFFBF7;
        box-shadow: 0px 5.753px 18.411px -3.452px rgba(0, 0, 0, 0.70);
        padding: 30px;
    }

    .fundraiser_sticky_sidebar {
        position: sticky;
        top: 0;

    }

    .fundraiser_sidebar_btn {
        text-align: center;
        display: flex;

        flex-direction: column;
        margin-bottom: 20px;

    }

    .fundraiser_sidebar_btn a {
        border-radius: 50px;
        padding: 12px 68px;
        background: #284B63;
        font-family: var(--font-family);
        font-weight: 600;
        font-size: 20px;
        text-align: center;
        color: #FFF;
        text-decoration: none;
        margin: 10px 10px;
        border: 2px solid #284b63;
    }

    .fundraiser_sidebar_btn a:hover {

        background: #284b6300;
        border: 2px solid #284b63;
        color: #284b63;

    }

    .recent_donation {
        color: #252525;
        font-family: var(--third-family, Arial);
        font-size: 18.728px;
        font-style: normal;
        font-weight: 700;
        line-height: 28.092px;
        /* 150% */
        text-decoration-line: underline;
        text-decoration-style: solid;
        text-decoration-skip-ink: auto;
        text-decoration-thickness: auto;
        text-underline-offset: auto;
        margin-top: -10px;
    }

    /*.see_all_top_btn {*/
    /*    text-align: center;*/
    /*    display: flex;*/
    /*    flex-direction: row;*/
    /*    border-radius: 50px;*/
    /*    gap: 10px;*/
    /*}*/

    /*.see_all_top_btn a {*/

    /*    padding: 13.233px 39.86px 13.808px 39.837px;*/

    /*    color: #000;*/
    /*    text-align: center;*/
    /*    font-family: var(--font-family-Font-);*/
    /*    font-size: 17.692px;*/
    /*    font-style: normal;*/
    /*    font-weight: 700;*/
    /*    line-height: 18.411px;*/
        /* 104.065% */
    /*    border-radius: 13.808px;*/
    /*    border: 1.151px solid #000;*/
    /*    text-decoration: none;*/
    /*}*/
    
    .see_all_top_btn {
    text-align: center;
    display: flex;
    flex-direction: row;
    border-radius: 50px;
    gap: 10px;
    flex-wrap: nowrap;          /* 🔥 buttons ek line me rahen */
    justify-content: center;
    align-items: center;
}

.see_all_top_btn a {
    padding: 13.233px 39.86px 13.808px 39.837px;
    color: #000;                /* ✅ same colour */
    text-align: center;
    font-family: var(--font-family-Font-);
    font-size: 17.692px;
    font-style: normal;
    font-weight: 700;
    line-height: 18.411px;
    border-radius: 13.808px;
    border: 1.151px solid #000; /* ✅ same border */
    text-decoration: none;
    white-space: nowrap;        /* 🔥 text do line me break nahi hoga */
}

    

    .goal_5000 {
        color: #252525;
        font-family: var(--font-family);
        font-size: 30px;
        font-style: normal;
        font-weight: 700;
        line-height: 27.616px;
        /* 76.712% */
        margin: 0px;
    }

    .goal_p {
        color: #6F6F6F;
        font-family: var(--font-family);
        font-size: 12px;
        font-style: normal;
        font-weight: 700;
        line-height: 24.164px;
        /* 150% */
        margin: 0px;
    }

    .thinking_yo_para {
        color: #252525;
        font-family: var(--font-family);
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: 24px;
        /* 150% */
    }

    .create_7d {
        color: #252525;
        font-family: var(--font-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 24px;
        /* 150% */
    }

    .medical_para {
        color: #252525;
        font-family: var(--font-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 24px;
        /* 150% */
        text-decoration-line: underline;
        text-decoration-style: solid;
        text-decoration-skip-ink: auto;
        text-decoration-thickness: auto;
        text-underline-offset: auto;

    }

    .report_fundraiser {
        color: #252525;
        text-align: center;
        font-family: var(--font-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 24px;
        /* 150% */
    }

    .r_100 {

        color: #252525;
        font-family: var(--font-family);
        font-size: 18.728px;
        font-style: normal;
        font-weight: 400;
        line-height: 28.092px;
        /* 150% */
    }

    .verified_fundriaser_bnt1 {
        border-radius: 9999px;
        border: 1px solid, #008748;
        background: #CEF3BD;
        padding: 5px 10px;
        margin-left: 30px;
    }

    .verified_span {
        color: #015D32;

        font-family: var(--font-family-Font);
        font-size: 13.891px;
        font-style: normal;
        font-weight: 700;
        line-height: 14px;
        /* 100.787% */
    }

    .fundraiserGabby {
        color: #252525;


        font-family: var(--font-family-Font);
        font-size: 16px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
    }

    .svg_li li {
        margin: 0px 20px !important;
    }

    .fund_raisers_grid_item_tags_wrapper_svg {
        padding: 0px;
        list-style: none;
        text-align: center;
    }

    .fund_raisers_grid_item_tags_wrapper_svg li {
        display: inline-block;
        font-family: var(--font-family);
        font-weight: 600;
        font-size: 10px;
        line-height: 1.62;
        text-transform: capitalize;
        color: #fff;
        gap: 10px;
        padding: 2px 13px;
        backdrop-filter: blur(7.174637794494629px);
        background: #464646;
        border-radius: 19px;

        margin: 0px 20px !important;
        margin-top: 10px !important;
    }

    .Show_your_support_btn a:hover {

        background: #284b6300;
        border: 2px solid #284b63;
        color: #284b63;
        border: 2px solid #284b63;

    }

    .progress_88 {
        width: 80px;
        height: 80px;
        line-height: 150px;
        background: none;
        margin: 0 auto;
        box-shadow: none;
        position: relative;
    }

    .progress_88:after {
        content: "";
        width: 100%;
        height: 100%;
        border-radius: 50%;
        border: 12px solid #fff;
        position: absolute;
        top: 0;
        left: 0;
    }

    .progress_88>span {
        width: 50%;
        height: 100%;
        overflow: hidden;
        position: absolute;
        top: 0;
        z-index: 1;
    }

    .progress_88 .progress-left_88 {
        left: 0;
    }

    .progress_88 .progress-bar_88 {
        width: 100%;
        height: 100%;
        background: none;
        border-width: 12px;
        border-style: solid;
        position: absolute;
        top: 0;
    }

    .progress_88 .progress-left_88 .progress-bar_88 {
        left: 100%;
        border-top-right-radius: 80px;
        border-bottom-right-radius: 80px;
        border-left: 0;
        -webkit-transform-origin: center left;
        transform-origin: center left;
    }

    .progress_88 .progress-right_88 {
        right: 0;
    }

    .progress_88 .progress-right_88 .progress-bar_88 {
        left: -100%;
        border-top-left-radius: 80px;
        border-bottom-left-radius: 80px;
        border-right: 0;
        -webkit-transform-origin: center right;
        transform-origin: center right;
        animation: loading-1 1.8s linear forwards;
    }

    .progress_88 .progress-value_88 {
        width: 40%;
        height: 50%;
        border-radius: 50%;
        /* background: #ffffff; */
        font-family: var(--font-family);
        font-size: 20px;
        color: #000;
        line-height: 135px;
        text-align: center;
        position: absolute;
        top: -32%;
        left: 23%;
        font-weight: 700;
    }

    .progress_88.blue_88 .progress-bar_88 {
        border-color: #219D80;
    }

    .progress_88.blue_88 .progress-left_88 .progress-bar_88 {
        animation: loading-2 1.5s linear forwards 1.8s;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        border: 2px solid #fff;
        border-radius: 50px;
        background-size: 50%;
    }

    .carousel-control-next,
    .carousel-control-prev {
        width: 10%;
    }

    .Choose_donate_modal1 {
        color: #252525;
        font-family: var(--font-family);
        font-size: 15.625px;
        font-style: italic;
        font-weight: 400;
        line-height: 24px;
    }
    
    .carousel-item {
    background-color: white;
    }

    .Choose_donate__modal {
        color: #252525;
        font-family: var(--font-family);
        font-size: 15.625px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
    }

    .doantionamount {
        padding-top: 16px;
        padding-bottom: 23px;
    }

    .donate_page_img {
        border-radius: 8px;
    }

    .Testdonate_para {
        color: #000;
        font-family: var(--font-family);
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: 24px;
        /* 150% */
        text-transform: capitalize;
    }

    .svginfo {
        border-radius: 50px;
        border: 3px solid #FACC15;
        padding: 9px;

    }

    .donate_name {
        color: #000;
        font-family: var(--font-family);
        font-size: 14px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
    }

    .donate_organizer_para {
        color: #FACC15;
        font-family: var(--font-family);
        font-size: 14px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        margin-left: 51px;
        margin-top: -14px;
    }

    .info_donate {
        padding-bottom: 40px;
        padding-top:20px;
    }


    .Sent_message_btn:hover {

        background: #284b6300;
        border: 2px solid #284b63;
        color: #284b63;
        border: 2px solid #284b63;

    }

    .quick_share_modal {
        background: #F4F2EC;
    }

    .quickshare_para {
        color: #000;
        font-family: var(--font4);
        font-size: 25.217px;
        font-style: normal;
        font-weight: 700;
        line-height: 31.749px;
        /* 125.902% */
    }

    .social_share_iconall {
        display: flex;
        padding: 16.646px 24px 0px 26px;
        flex-direction: column;
        align-items: flex-start;
        align-self: stretch;
        border-radius: 26.458px 26.458px 0px 0px;
        background: #FFF;

    }

    .Reach_donor_para1 {
        color: #252525;
        font-family: var(--font-family);
        font-size: 24.804px;
        font-style: normal;
        font-weight: var(--font-weight-700, 700);
        line-height: 31.749px;
        /* 128% */
    }

    .Reach_donor_para2 {
        color: #6F6F6F;
        font-family: var(--font-family);
        font-size: 17.638px;
        font-style: normal;
        font-weight: var(--font-weight-400, 400);
        line-height: 26.458px;
        /* 150% */
    }

    .share_modalfb {
        color: #252525;
        text-align: center;
        font-family: var(--font-family);
        font-size: 16.949px;
        font-style: normal;
        font-weight: 700;
        line-height: 26.458px;
        /* 156.098% */
        text-decoration: none;
    }

    .share_modal_all_iconss a {
        text-decoration: none;

    }

    .facebook_link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        /* Space between icon and text */
        margin-bottom: 26px;

    }

    .social_share_iconall1 {
        display: flex;
        padding: 10px 4px 4px 2px;
        /* flex-direction: column; */
        align-items: flex-start;
        align-self: stretch;
        border-radius: 26px;
        background: #FFF;
        margin-bottom: 18px;

    }

    .modal_body2 {
        padding: 1rem 1rem 0rem 1rem;
    }

    .Your_unique {
        color: #6F6F6F;
        font-family: var(--font-family);
        font-size: 13.229px;
        font-style: normal;
        font-weight: 400;
        line-height: 17.638px;
        /* 133.333% */
    }

    .anchor_link {
        color: #252525;
        font-family: var(--font-family);
        font-size: 17.638px;
        font-style: normal;
        font-weight: 400;
        line-height: 26.458px;
        top: 14px;

        display: inline-block;
        margin-top: -15px;
    }

    .link_anchr_span {
        color: #252525;
        text-align: center;
        font-family: var(--font-family);
        font-size: 15.072px;
        font-style: normal;
        font-weight: var(--font-weight-700, 700);
        line-height: 23.15px;
    }

    .copy_link_btn {

        background: white;
        border: none;

    }

    @keyframes loading-1 {
        0% {
            -webkit-transform: rotate(0deg);
            transform: rotate(0deg);
        }

        100% {
            -webkit-transform: rotate(180deg);
            transform: rotate(180deg);
        }
    }

    @keyframes loading-2 {
        0% {
            -webkit-transform: rotate(0deg);
            transform: rotate(0deg);
        }

        100% {
            -webkit-transform: rotate(144deg);
            transform: rotate(144deg);
        }
    }

    @keyframes loading-3 {
        0% {
            -webkit-transform: rotate(0deg);
            transform: rotate(0deg);
        }

        100% {
            -webkit-transform: rotate(90deg);
            transform: rotate(90deg);
        }
    }

    @keyframes loading-4 {
        0% {
            -webkit-transform: rotate(0deg);
            transform: rotate(0deg);
        }

        100% {
            -webkit-transform: rotate(36deg);
            transform: rotate(36deg);
        }
    }

    @keyframes loading-5 {
        0% {
            -webkit-transform: rotate(0deg);
            transform: rotate(0deg);
        }

        100% {
            -webkit-transform: rotate(126deg);
            transform: rotate(126deg);
        }
    }

    @media(max-width:1400px) {
        .Fundraisers-Profile-Page_p {
            font-size: 32px;
        }

        .goal_5000 {
            font-size: 24px;
        }

        .goal_p {
            font-size: 10px;
        }

    }

    @media only screen and (max-width: 990px) {
        .progress_88 {
            margin-bottom: 20px;
        }
    }

    /* for mobile */
    @media screen and (max-width: 768px) {
        .Fundraisers-Profile-Page {
            padding: 0px;

        }

        .Fundraisers-Profile-Page_bg_ {
            border-radius: 70px;
            background: #FFFBF7;
            box-shadow: 0px 5.753px 18.411px -3.452px rgba(0, 0, 0, 0.20);
            padding: 15px !important;


        }

        .Fundraisers-Profile-Page_p {

            font-size: 23px;
            text-align: center;

        }

        .show_yor_support_text_mobile {

            width: 14%;
        }

        .show_yor_support_text {

            font-size: 16px;

            line-height: 9px;
        }

        .Show_your_support_btn a {
            display: flex;
        }

        .Show_your_support_btn a {
            display: flex;

            justify-content: center;
            margin: 19px;
        }

        .fundriaser_organizer_h3 {

            font-size: 18.438px;

        }

        .thinking_yo_para {
            font-size: 14px;
        }

        .create_7d {

            font-size: 14px;

        }

        .goal_5000 {

            font-size: 20px;

        }

        .fundraiser_profile_sticky_sidebar {
            padding: 12px;
        }

        .box_shadwo112 {
            border-radius: 13.808px;
            background: #FDF3E8;
        }

        .fundraiser_sticky_sidebar {
            position: static;
            top: 0;
            width: 100%;
            padding-top: 35px;
            margin: 40px 0px;
        }

        .fundraiser_sidebar_btn a {

            display: flex;
            justify-content: center;
            font-size: 15px;
        }

        /*.see_all_top_btn {*/
        /*    display: flex;*/
        /*    flex-direction: column;*/
        /*    margin-top: -29px;*/
        /*}*/
        
        .see_all_top_btn {
        flex-direction: column;
        margin-top: -29px;
        }
        
        .Gabby_Johnson_is {
            padding-top: 20px;
        }

        .Gabby_Johnson_is_svg {

            position: relative;
            left: 20px;
        }

        .fund_raisers_grid_item_tags_wrapper_svg li {
            margin: 0px 0px 5px !important;
        }

    }

    @media(max-width:600px) {
        .verified_fundriaser_bnt1 {
            margin-left: 0px;
        }

        .fundraiserGabby {
            font-size: 11px;
        }

        .share_modalfb {
            font-size: 13.949px;
        }

        .Reach_donor_para1 {
            font-size: 17px;
        }

        .anchor_link {
            margin-top: -10px;
        }
    }
    
        .carousel-inner img {
            width: 100%;
            height: 400px;
            object-fit: contain;
            border-radius: 30px;
            max-width: 800px; /* 800px → 690px */
            margin: 0 auto;
        }

        /* Large desktops (1400px se kam) */
        @media (max-width: 1400px) {
            .carousel-inner img {
                height: 380px;
                max-width: 690px; /* thoda chhota */
            }
        }
        
        /* Laptops / smaller desktops (1140px se kam) */
        @media (max-width: 1140px) {
            .carousel-inner img {
                height: 350px;
                max-width: 670px;
            }
        }
        
        /* Medium screens (tablets, 768px se kam) */
        @media (max-width: 768px) {
            .carousel-inner img {
                height: 300px;
                max-width: 660px;
            }
        }
        
        /* Small screens (mobile phones, 480px se kam) */
        @media (max-width: 480px) {
            .carousel-inner img {
                height: 200px;
                max-width: 100%;
                border-radius: 20px;
            }
        }

    
        .donate-share-btn {
            background-color: #F5E9D4;      
            border: 1px solid #D6C4A8;      
            color: #000;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            display: inline-block;
            margin-right: 10px;
            text-decoration: none;
        }
    
        .donate-share-btn:hover{
            background-color: #F5E9D4;      
            border: 1px solid #D6C4A8;      
            color: #000;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            display: inline-block;
            margin-right: 10px;
            text-decoration: none;
        }
    
        .donate-share-btn[disabled] {
            opacity: 0.6;
            cursor: no-drop;
        }
        
        @media (min-width: 992px) and (max-width: 1399px) {
        .fundraiser-bills-row {
            flex-direction: column;
        }
    
        .fundraiser-bills-row > div {
            width: 100%;
        }
    }
    
    #carouselExampleControls,
    #carouselExampleControls .carousel-inner,
    #carouselExampleControls .carousel-item {
        background-color: #FFFBF7;
    }
</style>

<body class="fundraiser_profile_page_body">

    <?php include('inc/header.php'); ?>
    <?php
    $Q="SELECT * FROM `fund_raise_applications` where `id`='".$_GET['id']."'";
    $rs=mysqli_query($conn,$Q);
    $rows=mysqli_fetch_assoc($rs);
    // print_r($rows);
    // echo "<pre>"; print_r($row); 
    ?>
    <section class="Fundraisers-Profile-Page  ">
        <div class="container-xl">
            <div class="row  Fundraisers-Profile-Page_bg_">
                <div class="col-xxl-12">
                    <p class="Fundraisers-Profile-Page_p"><?php echo  $rows['fundraiser_title']; ?></p>
                </div>
                <div class="col-xxl-8 col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php
                            if($rows['cover_photo']){
                                ?>
                                        <div class="carousel-item active">
                                            <img src="<?php echo $rows['cover_photo']; ?>" class="d-block " alt="...">
                                        </div>
                                
                                <?php
                            }else{
                                    ?>
                                    <div class="carousel-item active">
                                        <img src="./assets/images/dummy_girl.png" class="d-block " alt="...">
                                    </div>
                                
                                <?php
                            }
                            
                            ?>
                       
                            <!--<div class="carousel-item">-->
                            <!--    <img src="./assets/images/dummy_girl.png" class="d-block " alt="...">-->
                            <!--</div>-->
                            <!--<div class="carousel-item">-->
                            <!--    <img src="./assets/images/dummy_girl.png" class="d-block " alt="...">-->
                            <!--</div>-->
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                    <div class="fundraiser_ul_li pt-2 ">
                        <ul class="fund_raisers_grid_item_tags_wrapper_svg">
                            <?php 
                                $row = $rows; 
                            ?>

                            <?php if (!empty($row['what_best_desc_type']) && trim(str_replace(['[', ']', '"'], '', $row['what_best_desc_type'])) !== ''): ?>
                                <li class="mb-2">
                                    <?php
                                        $categoryIcon = "";
                                        if($row['what_best_desc_type'] == 'medical') {
                                            $categoryIcon = '<svg width="18" height="18" fill="#ffffff" viewBox="0 0 14 14" role="img" focusable="false" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="m 6.28989,12.87055 c -0.50058,-0.3012 -0.84444,-0.6893 -0.9954,-1.1234 -0.0964,-0.2772 -0.0612,-0.5377 0.11306,-0.8353 0.0983,-0.1679 0.51285,-0.5848 0.75166,-0.7558 0.099,-0.071 0.17753,-0.1388 0.17441,-0.1508 -0.003,-0.012 -0.0875,-0.072 -0.18741,-0.1346 -0.3498,-0.2171 -0.67861,-0.4953 -0.85437,-0.7231 -0.0737,-0.095 -0.16033,-0.2842 -0.19186,-0.4181 -0.0893,-0.3788 0.2201,-1.0159 0.63134,-1.3001 0.0315,-0.022 0.0526,-0.043 0.0469,-0.048 -0.006,0 -0.12639,-0.032 -0.26827,-0.06 C 4.73383,7.16405 3.9012,6.92005 3.56899,6.75255 3.13203,6.53225 2.86389,6.23735 2.86743,5.98105 c 0.003,-0.1985 0.19504,-0.4479 0.45019,-0.5839 0.33064,-0.1762 0.81341,-0.2534 1.74593,-0.2792 0.63471,-0.017 0.82289,-0.01 0.99262,0.057 0.13193,0.049 0.1784,0.1215 0.16351,0.2536 -0.0147,0.1305 -0.074,0.2115 -0.20056,0.2742 -0.0913,0.045 -0.13664,0.049 -0.49248,0.047 -0.66056,0 -1.31942,0.06 -1.55303,0.1533 -0.0779,0.031 -0.0897,0.044 -0.0668,0.072 0.0762,0.092 0.69533,0.3382 1.25138,0.4981 0.43784,0.1259 1.49028,0.3841 1.50515,0.3692 0.006,-0.01 0.004,-0.4702 -0.005,-1.0306 l -0.0172,-1.0187 -0.17268,-0.013 c -0.12475,-0.01 -0.21795,-0.034 -0.3358,-0.088 l -0.16312,-0.075 -0.11235,0.056 c -0.0979,0.049 -0.14568,0.056 -0.37184,0.056 -0.25085,0 -0.26514,0 -0.42972,-0.084 l -0.17023,-0.085 -0.14484,0.061 c -0.12896,0.054 -0.17577,0.061 -0.42676,0.061 -0.27122,0 -0.28783,0 -0.43824,-0.077 l -0.15633,-0.077 -0.14805,0.053 c -0.12278,0.044 -0.19606,0.053 -0.42946,0.053 -0.31245,-1e-4 -0.43361,-0.033 -0.65778,-0.1807 -0.11233,-0.074 -0.12451,-0.076 -0.37408,-0.079 -0.29455,0 -0.47703,-0.05 -0.66768,-0.1727 -0.12635,-0.081 -0.35619,-0.3164 -0.40927,-0.4191 l -0.0329,-0.064 0.28526,0 c 0.68301,-0.01 1.37192,-0.2681 2.11447,-0.8005 0.30846,-0.2212 0.49531,-0.3789 0.91107,-0.7691 0.20442,-0.1918 0.42076,-0.3833 0.48075,-0.4255 0.31967,-0.2249 0.5255,-0.1368 0.85653,0.3665 0.10727,0.1631 0.24026,0.3373 0.29554,0.3872 0.14251,0.1285 0.32737,0.2069 0.52018,0.2207 0.15126,0.011 0.16051,0.01 0.16051,-0.038 0,-0.03 -0.0252,-0.062 -0.0656,-0.083 -0.10726,-0.055 -0.25684,-0.2152 -0.32214,-0.3441 -0.21771,-0.4296 -0.0338,-0.9468 0.41122,-1.1561 0.13264,-0.062 0.17833,-0.072 0.35177,-0.072 0.17345,0 0.21914,0.01 0.35178,0.072 0.2732,0.1285 0.45168,0.3669 0.49088,0.6558 0.0217,0.1597 -0.008,0.3579 -0.0719,0.4866 -0.0564,0.1129 -0.23741,0.3085 -0.33108,0.3578 -0.0392,0.021 -0.0645,0.053 -0.0645,0.083 0,0.047 0.009,0.049 0.16437,0.038 0.19816,-0.014 0.4135,-0.1113 0.54396,-0.2453 0.0478,-0.049 0.17442,-0.2208 0.28142,-0.3815 0.2376,-0.3569 0.35662,-0.4565 0.54549,-0.4565 0.16271,0 0.29028,0.078 0.58604,0.3579 0.4368,0.4136 0.71791,0.659 0.98161,0.8568 0.79132,0.5935 1.5209,0.8834 2.23663,0.8887 l 0.28572,0 -0.0334,0.065 c -0.0535,0.1034 -0.2829,0.3386 -0.40974,0.42 -0.19065,0.1223 -0.37312,0.1695 -0.66767,0.1726 -0.24957,0 -0.26175,0.01 -0.37408,0.079 -0.22417,0.1473 -0.34533,0.1806 -0.65779,0.1808 -0.23459,10e-5 -0.30645,-0.01 -0.43185,-0.054 l -0.15043,-0.054 -0.15321,0.078 c -0.14831,0.075 -0.16226,0.078 -0.43586,0.078 -0.25177,0 -0.29846,-0.01 -0.42748,-0.061 l -0.14484,-0.061 -0.17024,0.085 c -0.16457,0.082 -0.17887,0.084 -0.42972,0.084 -0.22616,0 -0.27391,-0.01 -0.37183,-0.056 l -0.11235,-0.056 -0.16312,0.075 c -0.11778,0.054 -0.21107,0.079 -0.33557,0.088 l -0.17244,0.013 -0.0153,0.3524 c -0.008,0.1938 -0.0153,0.6514 -0.0153,1.017 0,0.5593 0.005,0.6646 0.0334,0.6646 0.0696,0 1.42222,-0.3522 1.71177,-0.4457 0.52286,-0.1689 0.9783,-0.3835 0.94122,-0.4435 -0.0223,-0.036 -0.26277,-0.096 -0.52884,-0.1326 -0.15863,-0.022 -0.52079,-0.041 -0.87943,-0.048 -0.5691,-0.01 -0.61677,-0.014 -0.71527,-0.063 -0.0747,-0.037 -0.12185,-0.082 -0.16132,-0.1538 -0.0496,-0.091 -0.0528,-0.1119 -0.0287,-0.1922 0.0592,-0.1978 0.20442,-0.2375 0.85729,-0.2345 1.29578,0.01 1.91506,0.1254 2.26047,0.436 0.13154,0.1182 0.23839,0.3145 0.23803,0.4371 -3e-4,0.1044 -0.0929,0.2971 -0.19959,0.4152 -0.31105,0.3443 -1.14087,0.6578 -2.43261,0.919 -0.15156,0.031 -0.27555,0.061 -0.27555,0.068 0,0.01 0.057,0.057 0.12667,0.1115 0.22629,0.1767 0.41071,0.4591 0.50714,0.7766 0.1744,0.5742 -0.13705,1.0519 -1.06423,1.6325 l -0.16072,0.1006 0.11099,0.076 c 0.54698,0.3763 0.92819,0.8435 0.99815,1.2232 0.0944,0.5126 -0.36967,1.1871 -1.10135,1.6006 l -0.14835,0.084 0.0477,-0.081 c 0.3907,-0.6622 0.56075,-1.0922 0.53841,-1.3616 -0.0132,-0.1595 -0.12344,-0.3885 -0.27395,-0.5693 -0.12946,-0.1554 -0.42384,-0.4126 -0.44649,-0.3899 -0.007,0.01 -0.019,0.3897 -0.0258,0.8498 -0.0136,0.9208 -0.0158,0.9345 -0.15731,1.0017 -0.10239,0.049 -0.2145,0.03 -0.28765,-0.048 -0.0738,-0.079 -0.09,-0.2843 -0.0921,-1.1667 -9e-4,-0.3837 -0.008,-0.6977 -0.0159,-0.6977 -0.008,0 -0.0812,0.053 -0.16292,0.1183 -0.22477,0.1788 -0.44634,0.4309 -0.53209,0.6052 -0.0693,0.1409 -0.0763,0.1748 -0.0757,0.3666 4.5e-4,0.1706 0.0127,0.244 0.0633,0.3796 0.0905,0.2426 0.26374,0.582 0.46794,0.9165 0.0256,0.042 0.0429,0.076 0.0385,0.076 -0.004,0 -0.10005,-0.055 -0.21259,-0.1231 z m 0.39248,-5.0538 c -0.008,-0.042 -0.0204,-0.076 -0.0285,-0.076 -0.008,0 -0.10091,0.042 -0.20613,0.093 -0.37034,0.1792 -0.54221,0.4021 -0.56745,0.7359 -0.0122,0.1613 -0.008,0.1854 0.0487,0.2822 0.0748,0.1276 0.18263,0.2173 0.50733,0.4218 l 0.24624,0.1551 0.007,-0.7676 c 0.004,-0.4222 6e-4,-0.8019 -0.007,-0.8438 z m 0.9375,1.367 c 0.27635,-0.1825 0.40781,-0.3274 0.41402,-0.4564 0.0162,-0.3359 -0.0678,-0.5511 -0.28058,-0.7191 -0.11653,-0.092 -0.42114,-0.259 -0.43705,-0.2397 -0.003,0 -0.0121,0.3695 -0.0198,0.8125 -0.0125,0.722 -0.0102,0.8039 0.0224,0.7913 0.02,-0.01 0.15546,-0.093 0.30096,-0.1886 z"></path></g></svg>';
                                        } else if($row['what_best_desc_type'] == 'living'){
                                            $categoryIcon = '<svg width="18" height="18" fill="#ffffff" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 245 256" enable-background="new 0 0 245 256" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M190,63.24V7h-31v27.73L122.97,1.82L1.94,110.15l18.4,20.74L39,114.04V254h167V115.08l18.36,16.85l18.89-20.22L190,63.24z M128.49,206.73v13.8h-13.18v-12.68c-9.22-0.6-17.91-2.92-23.02-5.81l4.01-15.49c5.81,2.89,13.8,5.78,22.5,5.78 c7.5,0,12.71-2.89,12.71-8.6c0.5-5.21-4.11-8.1-13.91-11.59c-14.4-4.61-24.19-11.51-24.19-24.81c0-12.09,8.6-21.31,23-24.2v-12.6 h13.2v12.11c9.19,0.6,15,2.29,19.58,4.58l-3.98,15c-3.52-1.69-9.82-4.58-19.61-4.58c-8.59,0-11.49,3.98-11.49,7.5 c0,4.58,4.59,7.5,16.1,11.48c16.09,5.81,22.5,13.21,22.5,25.32C152.71,194.05,144.11,204.44,128.49,206.73z"></path> </g></svg>';
                                        } else if($row['what_best_desc_type'] == 'school'){
                                            $categoryIcon = '<svg width="18" height="18" fill="#ffff" height="200px" width="200px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 511.999 511.999" xml:space="preserve" stroke="#ffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <path d="M212.164,212.201c7.483-6.361,12.245-15.833,12.245-26.403c0-19.109-15.545-34.654-34.654-34.654h-26.403 c-4.557,0-8.251,3.694-8.251,8.251v96.808c0,4.558,3.694,8.252,8.251,8.252c4.557,0,8.251-3.694,8.251-8.251v-35.753h18.151 c10.008,0,18.151,8.142,18.151,18.151v17.601c0,4.557,3.694,8.251,8.251,8.251c4.557,0,8.251-3.694,8.251-8.251v-17.601 C224.409,228.036,219.648,218.562,212.164,212.201z M189.755,203.951h-18.151v-36.303h18.151c10.008,0,18.151,8.142,18.151,18.151 C207.907,195.808,199.765,203.951,189.755,203.951z"></path> </g> </g> <g> <g> <path d="M333.245,151.145h-26.403c-4.558,0-8.251,3.694-8.251,8.251v96.808c0,4.558,3.693,8.252,8.251,8.252 c4.558,0,8.251-3.694,8.251-8.251v-35.753h18.151c19.107,0,34.654-15.545,34.654-34.654S352.353,151.145,333.245,151.145z M333.245,203.951h-18.151v-36.303h18.151c10.009,0,18.151,8.142,18.151,18.151C351.397,195.808,343.254,203.951,333.245,203.951z "></path> </g> </g> <g> <g> <path d="M260.414,151.146c-4.557,0-8.251,3.694-8.251,8.251v96.808c0,4.557,3.693,8.251,8.251,8.251 c4.558,0,8.251-3.694,8.251-8.251v-96.808C268.665,154.84,264.972,151.146,260.414,151.146z"></path> </g> </g> <g> <g> <path d="M358.309,284.486H153.69c-4.557,0-8.251,3.694-8.251,8.251s3.694,8.251,8.251,8.251h204.619 c4.557,0,8.251-3.693,8.251-8.251C366.56,288.18,362.867,284.486,358.309,284.486z"></path> </g> </g> <g> <g> <path d="M335.059,319.14H176.94c-4.557,0-8.251,3.694-8.251,8.251s3.694,8.251,8.251,8.251h158.121c4.557,0,8.25-3.694,8.25-8.251 S339.617,319.14,335.059,319.14z"></path> </g> </g> <g> <g> <path d="M508.168,470.663c-12.293-7.924-24.913-15.225-37.809-21.915c2.612-9.663,11.315-32.998,35.583-39.698 c4.392-1.212,6.971-5.757,5.757-10.15c-1.214-4.392-5.75-6.973-10.15-5.757c-14.496,4.002-24.782,12.219-32.029,21.206 c0.44-22.133,9.267-42.874,24.965-58.572c3.223-3.222,3.223-8.446,0.001-11.668c-3.223-3.222-8.448-3.222-11.668,0 c-14.52,14.518-24.103,32.653-27.932,52.371c-4.218-6.961-9.299-13.465-15.201-19.367c-3.221-3.221-8.446-3.222-11.668,0 s-3.222,8.447,0.001,11.669c13.94,13.94,22.449,31.858,24.491,51.192c-11.474-5.341-23.144-10.208-34.988-14.583V187.673 c0-89.065-72.46-161.525-161.525-161.525c-89.059,0-161.514,72.459-161.514,161.525v237.716 c-11.846,4.375-23.517,9.242-34.992,14.584c2.043-19.335,10.55-37.253,24.491-51.192c3.222-3.222,3.222-8.446,0-11.668 c-3.222-3.222-8.447-3.222-11.668,0c-5.902,5.902-10.982,12.406-15.2,19.366c-3.829-19.717-13.412-37.851-27.931-52.37 c-3.222-3.222-8.447-3.222-11.668,0c-3.222,3.222-3.222,8.447,0,11.668c15.699,15.7,24.525,36.442,24.966,58.573 c-7.247-8.988-17.532-17.204-32.03-21.207c-4.392-1.212-8.937,1.364-10.15,5.757c-1.213,4.393,1.365,8.938,5.757,10.15 c24.279,6.703,32.979,30.053,35.586,39.697c-12.896,6.69-25.517,13.992-37.811,21.916c-3.076,1.982-4.479,5.754-3.445,9.266 c1.033,3.511,4.255,5.921,7.916,5.921h495.395c3.659,0,6.881-2.41,7.915-5.921C512.645,476.418,511.244,472.646,508.168,470.663z M110.984,187.673L110.984,187.673c0-79.966,65.052-145.022,145.011-145.022c79.966,0,145.022,65.057,145.022,145.022v231.979 c-46.48-15.2-95.348-23.048-145.019-23.048c-49.67,0-98.536,7.849-145.015,23.047V187.673z M38.125,469.347 c66.437-36.875,141.169-56.242,217.874-56.242s151.436,19.367,217.874,56.242H38.125z"></path> </g> </g> </g></svg>';
                                        } else if($row['what_best_desc_type'] == 'Memorial' || $row['what_best_desc_type'] == 'memorial'){
                                        $categoryIcon = '<svg viewBox="0 0 128 128" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M29.1457 72.5776C29.1457 69.2639 31.832 66.5776 35.1457 66.5776H108.946C109.997 66.5776 110.54 68.3297 109.788 69.0637C107.907 70.899 105.928 73.7536 105.928 77.6383C105.928 81.6481 108.037 84.6208 109.969 86.5028C110.713 87.2276 110.182 88.9049 109.143 88.9049H35.1457C31.832 88.9049 29.1457 86.2186 29.1457 82.9049V72.5776Z" fill="#ffffff"></path> <path d="M71.1729 30.4597C71.1729 36.225 66.8957 42.9865 58.3412 42.9865C49.7867 42.9865 45.5095 36.225 45.5095 30.4597C45.5095 24.2441 49.5601 22.895 53.9506 23.0261C55.7526 23.0799 58.3412 24.4518 58.3412 24.4518C58.3412 24.4518 60.9298 23.0799 62.7318 23.0261C67.1223 22.895 71.1729 24.1962 71.1729 30.4597Z" fill="white" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M62.1373 39.2439C63.4739 38.727 66.3931 36.6989 67.3769 32.7211" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M58.6725 24.0348C56.036 24.0597 53.6247 22.2716 52.988 17.1707C55.4999 18.1498 59.591 17.691 58.6725 24.0348Z" fill="white" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M58.7155 23.9529C59.8917 22.4826 61.6561 17.938 60.1323 14.6232" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M51.2845 32.1699C50.7356 31.1412 50.5807 29.4444 51.1411 28.1398" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M22.0248 50.1057C22.0248 46.792 24.7111 44.1057 28.0248 44.1057H99.5532C99.5532 44.1057 94.0142 47.6809 93.4375 54.4374C92.8608 61.1939 99.5532 64.7221 99.5532 64.7221H28.0248C24.7111 64.7221 22.0248 62.0358 22.0248 58.7221V50.1057Z" fill="white"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M100.642 45.7835C100.641 45.7841 100.64 45.7847 100.639 45.7853L100.62 45.7985C100.594 45.8159 100.55 45.8465 100.49 45.8901C100.37 45.9774 100.187 46.1163 99.9599 46.3056C99.5043 46.6858 98.8826 47.2611 98.2445 48.0225C96.964 49.5504 95.6735 51.7572 95.4303 54.6075C95.2062 57.2327 96.3737 59.274 97.7457 60.7536C98.4291 61.4907 99.1345 62.0535 99.6696 62.4311C99.9352 62.6185 100.154 62.7567 100.3 62.8446C100.372 62.8885 100.426 62.9195 100.459 62.9376C100.475 62.9467 100.485 62.9525 100.49 62.9551L100.488 62.9543L100.487 62.9536C100.489 62.9545 100.491 62.9553 100.492 62.9562C101.301 63.3865 101.715 64.3122 101.495 65.2025C101.274 66.0951 100.473 66.7221 99.5532 66.7221H28.0248C23.6065 66.7221 20.0248 63.1404 20.0248 58.7221V50.1057C20.0248 45.6874 23.6065 42.1057 28.0248 42.1057H99.5532C100.44 42.1057 101.221 42.6897 101.472 43.5404C101.722 44.3886 101.385 45.2999 100.644 45.7819C100.643 45.7825 100.643 45.783 100.642 45.7835ZM96.8803 62.7221C98.2728 64.0471 99.5532 64.7221 99.5532 64.7221H28.0248C24.7111 64.7221 22.0248 62.0358 22.0248 58.7221V50.1057C22.0248 46.792 24.7111 44.1057 28.0248 44.1057H99.5532C99.5532 44.1057 98.5035 44.7832 97.2705 46.1057C95.6711 47.8212 93.7632 50.6221 93.4375 54.4374C93.1131 58.2385 95.0894 61.0179 96.8803 62.7221Z" fill="#ffffff"></path> <path d="M16.8921 96.7604C16.8921 93.4467 19.5784 90.7604 22.8921 90.7604H94.4205C94.4205 90.7604 89.3969 93.9012 88.5625 100.937C87.7282 107.974 94.4205 111.377 94.4205 111.377H22.8921C19.5784 111.377 16.8921 108.69 16.8921 105.377V96.7604Z" fill="white"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M95.4857 92.4531C95.4855 92.4532 95.4859 92.453 95.4857 92.4531C95.4846 92.4538 95.4835 92.4545 95.4824 92.4552C95.4823 92.4552 95.4824 92.4551 95.4824 92.4552M92.1875 92.7604C93.3915 91.4037 94.4205 90.7604 94.4205 90.7604H22.8921C19.5784 90.7604 16.8921 93.4467 16.8921 96.7604V105.377C16.8921 108.69 19.5784 111.377 22.8921 111.377H94.4205C94.4205 111.377 93.1224 110.717 91.7409 109.377C89.9856 107.674 88.0956 104.875 88.5625 100.937C89.0192 97.0857 90.7313 94.4013 92.1875 92.7604ZM95.3285 109.595C95.3305 109.596 95.3324 109.597 95.3344 109.598C95.3353 109.598 95.3351 109.598 95.3344 109.598C96.1541 110.019 96.5804 110.946 96.3654 111.843C96.1498 112.742 95.3455 113.377 94.4205 113.377H22.8921C18.4738 113.377 14.8921 109.795 14.8921 105.377V96.7604C14.8921 92.3421 18.4738 88.7604 22.8921 88.7604H94.4205C95.3126 88.7604 96.0969 89.3513 96.3429 90.2089C96.5879 91.0626 96.2404 91.9751 95.4909 92.4498C95.4893 92.4508 95.4872 92.4521 95.4857 92.4531M95.3331 109.597C95.3291 109.595 95.3192 109.59 95.3038 109.581C95.2729 109.564 95.2204 109.535 95.1494 109.493C95.0072 109.41 94.793 109.277 94.5329 109.095C94.0088 108.729 93.3203 108.18 92.6603 107.452C91.3488 106.006 90.2196 103.947 90.5486 101.173C90.9122 98.1065 92.182 95.9092 93.3531 94.4758C93.9408 93.7565 94.5017 93.2327 94.9049 92.8959C95.1059 92.7279 95.266 92.6079 95.3681 92.5346C95.4191 92.4981 95.4555 92.4733 95.475 92.4603L95.4857 92.4531L95.4836 92.4544L95.4824 92.4552M95.3331 109.597L95.332 109.597L95.3298 109.595" fill="#ffffff"></path> <path d="M35.1372 72.6205H81.7591" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M35.1372 77.7415H60.5868" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M76.9472 43.4194H85.234V55.6798C85.234 56.5707 84.1569 57.0169 83.5269 56.3869L81.7977 54.6577C81.4072 54.2672 80.774 54.2672 80.3835 54.6577L78.6543 56.3869C78.0243 57.0169 76.9472 56.5707 76.9472 55.6798V43.4194Z" fill="#ffffff"></path> <path d="M21.45 95.9478H68.0719" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M21.45 101.069H46.8996" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M27.4382 49.4528H66.5749" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>';
                                        } else {
                                            $categoryIcon = '<svg version="1.1" width="18" height="18" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="115px" height="115px" viewBox="-3.2 -3.2 38.40 38.40" enable-background="new 0 0 32 32" xml:space="preserve" fill="#ffffff" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"><rect x="-3.2" y="-3.2" width="38.40" height="38.40" rx="0" fill="#464646" strokewidth="0"></rect></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path fill="#ffffff" d="M16,32c8.822,0,16-7.178,16-16S24.822,0,16,0S0,7.178,0,16S7.178,32,16,32z M7.71,3.51 c-0.877,2.364-1.313,4.809-1.246,7.287c0.05,1.798,0.357,3.599,0.917,5.355c0.435,1.36,1.003,2.655,1.691,3.848 c0.11,0.192,0.225,0.381,0.341,0.568c0.095,0.152,0.258,0.236,0.425,0.236c0.091,0,0.182-0.024,0.264-0.075 c0.234-0.146,0.307-0.454,0.161-0.688c-0.11-0.178-0.219-0.358-0.325-0.541c-0.651-1.131-1.191-2.359-1.604-3.651 c-0.531-1.667-0.823-3.376-0.87-5.079C7.393,8.162,7.88,5.587,8.937,3.056C8.986,2.936,9.038,2.818,9.09,2.7 C11.16,1.62,13.507,1,16,1c2.393,0,4.648,0.577,6.657,1.578c-2.48,0.423-4.809,1.267-6.919,2.563 c-1.531,0.939-2.938,2.107-4.179,3.471C10.597,9.667,9.76,10.808,9.072,12c-0.111,0.192-0.219,0.386-0.322,0.581 c-0.13,0.244-0.037,0.547,0.207,0.676c0.074,0.04,0.155,0.059,0.234,0.059c0.179,0,0.352-0.097,0.441-0.266 c0.098-0.184,0.199-0.367,0.305-0.55c0.652-1.131,1.447-2.212,2.36-3.215c1.179-1.294,2.513-2.401,3.964-3.293 c2.225-1.365,4.698-2.231,7.354-2.572c0.146-0.02,0.293-0.036,0.44-0.053c3.917,2.507,6.588,6.776,6.897,11.686 c-1.606-1.935-3.501-3.53-5.678-4.709c-1.582-0.857-3.297-1.491-5.097-1.884c-1.62-0.355-3.252-0.506-4.843-0.448 c-0.275,0.011-0.491,0.242-0.481,0.519c0.01,0.27,0.231,0.481,0.5,0.481c0.006,0,0.012,0,0.019,0 c1.496-0.056,3.054,0.088,4.593,0.425c1.707,0.373,3.334,0.975,4.833,1.786c2.295,1.244,4.281,2.953,5.958,5.151 c0.072,0.093,0.141,0.188,0.211,0.282c-0.215,4.934-2.808,9.258-6.677,11.834c0.877-2.364,1.313-4.809,1.246-7.287 c-0.05-1.798-0.357-3.599-0.917-5.355c-0.435-1.36-1.003-2.655-1.691-3.848c-0.11-0.192-0.225-0.381-0.341-0.568 c-0.146-0.235-0.455-0.305-0.688-0.161c-0.234,0.146-0.307,0.454-0.161,0.688c0.11,0.178,0.219,0.358,0.325,0.541 c0.651,1.131,1.191,2.359,1.604,3.651c0.531,1.667,0.823,3.376,0.87,5.079c0.071,2.607-0.416,5.183-1.473,7.714 c-0.05,0.119-0.101,0.238-0.153,0.356C20.84,30.38,18.493,31,16,31c-2.393,0-4.648-0.577-6.657-1.578 c2.479-0.423,4.809-1.267,6.919-2.563c1.533-0.941,2.939-2.109,4.179-3.471c0.963-1.056,1.8-2.196,2.487-3.389 c0.111-0.192,0.219-0.386,0.322-0.581c0.13-0.244,0.037-0.547-0.207-0.676c-0.242-0.13-0.547-0.036-0.676,0.207 c-0.098,0.184-0.199,0.367-0.305,0.55c-0.652,1.131-1.447,2.212-2.361,3.215c-1.176,1.293-2.51,2.4-3.963,3.293 c-2.225,1.365-4.698,2.231-7.354,2.572c-0.146,0.02-0.293,0.036-0.44,0.053c-3.917-2.507-6.588-6.776-6.897-11.686 c1.606,1.935,3.501,3.53,5.678,4.709c1.582,0.857,3.297,1.491,5.097,1.884C13.217,23.846,14.622,24,16,24 c0.223,0,0.443-0.004,0.665-0.012c0.275-0.011,0.491-0.242,0.481-0.519c-0.01-0.275-0.205-0.505-0.519-0.481 c-1.494,0.057-3.054-0.088-4.593-0.425c-1.707-0.373-3.334-0.975-4.833-1.786c-2.295-1.244-4.281-2.953-5.958-5.151 c-0.072-0.093-0.141-0.188-0.211-0.282C1.248,10.41,3.842,6.086,7.71,3.51z"></path> </g> </g></svg>';
                                        }
                                    ?>
                                    <?php echo $categoryIcon; ?>
                                    <span><?php echo $row['what_best_desc_type']; ?></span>
                                </li>
                            <?php endif; ?>

                            <?php if (!empty($row['religion']) && trim(str_replace(['[', ']', '"'], '', $row['religion'])) !== ''): ?>
                                <li class="mb-2">
                                    <?php
                                        $religionSvg = "";
                                        if($row['religion'] == 'Christian' || $row['religion'] == 'Christianity' || $row['religion'] == 'Protestant' || $row['religion'] == 'Catholic' || $row['religion'] == 'Non-denominational' || $row['religion'] == 'Baptist' || $row['religion'] == 'Presbyterian') {
                                            $religionSvg = '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.92446 2.10156H9.98943V6.23151H13.7752V8.29648H9.98943V15.868H7.92446V8.29648H4.13867V6.23151H7.92446V2.10156Z" fill="white" /></svg>';
                                        } else if($row['religion'] == 'Hindu') {
                                            $religionSvg = '<svg width="18" height="18" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:cc="http://creativecommons.org/ns#" xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#" xmlns:svg="http://www.w3.org/2000/svg" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 14 14" id="svg2" fill="#ffffff" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <metadata id="metadata8"> <rdf:rdf> <cc:work rdf:about=""> <dc:format>image/svg+xml</dc:format> <dc:type rdf:resource="http://purl.org/dc/dcmitype/StillImage"></dc:type> <dc:title></dc:title> </cc:work> </rdf:rdf> </metadata> <defs id="defs6"></defs> <rect width="14" height="14" x="0" y="0" id="canvas" style="fill:none;stroke:none;visibility:hidden"></rect> <path d="m 6,1.9999996 c 0,0 1.598346,2.8202261 4,0.5 0.330985,0.5 1,1.5 1,1.5 0,0 -3.443372,2.3559064 -5,-2 z m -5,2 c 0.288621,0.6087858 0.66053,1.357316 1,2 0.504453,-1 2,-1 2,-1 1,0 1.73386,0.3918109 1.73386,1.0271271 C 5.73386,6.6624429 5,6.9999996 4,6.9999996 c 0,0 0,1 0,1.4999997 1.310854,-0.248718 2.002635,0.789559 1.682148,1.5069877 C 5.074951,11.366339 1.503926,11.526643 0,8.9999993 c 0,3.9878227 3.441492,3.9999997 4,3.9999997 2,0 3,-2 3,-3.9999997 0.520803,0.543036 1.354855,0.545623 2,0 0.904803,-0.765275 1.258697,-2.0101201 2.5,-1.9999997 1.513712,0.01234 1.5,2.9999997 0.5,3.9999994 -1,1 -3.394042,0.644701 -4,-0.9999997 0,0.9999997 0,3.0013527 3,2.9999997 3,-0.0014 3.608129,-3.3839527 2.5,-5.9999994 C 12.815126,5.3831651 11.532891,4.9499037 10.150024,5.3783037 9.081908,5.7092038 9.130789,6.1826537 8.5,6.9999996 c -0.329439,0.395708 -0.5,1 -1.5,1 -0.347119,0 -0.771677,-0.274482 -1,-0.5 1.23814,-0.8848373 1.0558,-2.5870484 0,-3.5 -1.387852,-1.2000773 -3.840132,-0.9547373 -5,0 z m 6,-2 1,-0.99999999 1,0.99999999 -1,1 z" id="hinduist" style="fill:#ffffff;fill-opacity:1;stroke:none"></path> </g></svg>';
                                        } else if($row['religion'] == 'Jewish') {
                                            $religionSvg = '<svg height="18" width="18" version="1.1" id="_x32_" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="-51.2 -51.2 614.40 614.40" xml:space="preserve" fill="#ffffff" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"><rect x="-51.2" y="-51.2" width="614.40" height="614.40" rx="0" fill="#464646" strokewidth="0"></rect></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <style type="text/css"> .st0{fill:#ffffff;} </style> <g> <path class="st0" d="M403.801,256l44.896-77.76l29.007-50.237H419.69h-89.791l-44.896-77.758L255.996,0l-29.006,50.245 l-44.88,77.758h-89.8H34.296l29.007,50.237L108.199,256l-44.896,77.759l-29.007,50.238H92.31h89.8l44.88,77.758L255.996,512 l29.008-50.245l44.896-77.758h89.791h58.014l-29.007-50.238L403.801,256z M419.69,161.498l-39.938,69.192l-39.953-69.192H419.69z M255.996,66.988l39.945,69.192h-79.89L255.996,66.988z M92.31,161.498h79.891l-39.946,69.192L92.31,161.498z M92.31,350.502 l39.945-69.192l39.946,69.192H92.31z M255.996,445.012l-39.945-69.192h79.89L255.996,445.012z M310.569,350.502H201.44L146.875,256 l54.565-94.502h109.129L365.125,256L310.569,350.502z M339.799,350.502l39.953-69.192l39.938,69.192H339.799z"></path> </g> </g></svg>';
                                        } else if($row['religion'] == 'Muslim') {
                                            $religionSvg = '<svg fill="#ffffff" width="18" height="18" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="-107.52 -107.52 727.04 727.04" xml:space="preserve" stroke="#ffffff" stroke-width="0.0051200099999999995" transform="rotate(0)"><g id="SVGRepo_bgCarrier" stroke-width="0" transform="translate(0,0), scale(1)"><rect x="-107.52" y="-107.52" width="727.04" height="727.04" rx="0" fill="#464646" strokewidth="0"></rect></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="3.0720059999999996"></g><g id="SVGRepo_iconCarrier"> <g> <g> <path d="M509.626,81.138c-1.973-6.073-7.222-10.499-13.542-11.416l-57.415-8.343L412.993,9.351C410.168,3.625,404.336,0,397.951,0 s-12.217,3.625-15.043,9.35l-25.677,52.028l-57.415,8.343c-6.318,0.917-11.569,5.343-13.542,11.416 c-1.974,6.074-0.328,12.74,4.244,17.196l41.546,40.499l-9.808,57.183c-1.079,6.294,1.507,12.654,6.673,16.408 c5.164,3.751,12.012,4.249,17.666,1.277l51.354-27l51.355,27c5.649,2.969,12.5,2.477,17.666-1.278 c5.166-3.752,7.753-10.113,6.673-16.407l-9.808-57.183l41.546-40.498C509.954,93.878,511.6,87.212,509.626,81.138z"></path> </g> </g> <g> <g> <path d="M500.36,299.326c-6.315-3.812-14.383-3.051-19.874,1.879c-36.233,32.524-81.655,48.663-126.99,48.658 c-48.689-0.003-97.275-18.623-134.208-55.556c-71.321-71.321-74.351-186.054-6.897-261.2c4.928-5.49,5.691-13.556,1.879-19.874 c-3.813-6.317-11.307-9.398-18.46-7.599c-45.132,11.371-86.233,34.627-118.861,67.255c-100.524,100.524-100.533,263.225,0,363.758 c100.411,100.412,263.224,100.532,363.757,0c32.626-32.627,55.883-73.729,67.253-118.86 C509.76,310.631,506.677,303.138,500.36,299.326z"></path> </g> </g> </g></svg>';
                                        } else if($row['religion'] == 'Buddhist') {
                                            $religionSvg = '<svg width="18" height="18" viewBox="-6.4 -6.4 76.80 76.80" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--emojione-monotone" preserveAspectRatio="xMidYMid meet" fill="#ffffff" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"><rect x="-6.4" y="-6.4" width="76.80" height="76.80" rx="0" fill="#464646" strokewidth="0"></rect></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M60.345 30.346c-.509 0-.957.234-1.261.595c.071-.185.115-.384.115-.595c0-.914-.741-1.656-1.655-1.656c-.18 0-.35.036-.512.089a25.106 25.106 0 0 0-5.054-12.2c.152-.076.298-.172.425-.299a1.656 1.656 0 0 0-2.342-2.34a1.67 1.67 0 0 0-.19.233l-.043-.043c.082-.056.161-.118.233-.19a1.656 1.656 0 0 0-2.34-2.342a1.626 1.626 0 0 0-.3.425a25.109 25.109 0 0 0-12.2-5.053a1.65 1.65 0 0 0 .089-.513c0-.914-.741-1.654-1.655-1.654c-.21 0-.41.043-.596.115c.361-.304.596-.753.596-1.262a1.656 1.656 0 1 0-3.31 0c0 .509.235.958.596 1.262a1.638 1.638 0 0 0-.596-.115c-.913 0-1.654.74-1.654 1.654c0 .18.036.35.089.513a25.106 25.106 0 0 0-12.201 5.054a1.643 1.643 0 0 0-.299-.426a1.656 1.656 0 0 0-2.341 2.342c.073.072.152.135.234.191l-.043.043a1.628 1.628 0 0 0-.191-.234a1.656 1.656 0 0 0-2.341 2.34c.128.127.273.222.425.299a25.11 25.11 0 0 0-5.054 12.2a1.638 1.638 0 0 0-.512-.089c-.914 0-1.655.742-1.655 1.656c0 .21.043.409.114.594a1.648 1.648 0 0 0-1.26-.594c-.914 0-1.655.742-1.656 1.655c0 .913.742 1.655 1.655 1.655c.509 0 .958-.234 1.262-.594a1.643 1.643 0 0 0-.115.593c0 .914.741 1.655 1.655 1.655c.18 0 .35-.036.512-.089a25.098 25.098 0 0 0 5.055 12.2a1.644 1.644 0 0 0-.426.301a1.655 1.655 0 1 0 2.341 2.34c.073-.072.136-.152.191-.234l.043.043a1.76 1.76 0 0 0-.234.191a1.657 1.657 0 0 0 0 2.342a1.658 1.658 0 0 0 2.341 0a1.63 1.63 0 0 0 .3-.426a25.117 25.117 0 0 0 12.2 5.055a1.638 1.638 0 0 0-.089.512c0 .914.741 1.654 1.654 1.654c.21 0 .409-.043.594-.113c-.36.303-.594.752-.594 1.26a1.654 1.654 0 0 0 3.31 0c0-.508-.233-.957-.593-1.26c.185.07.384.113.593.113c.914 0 1.655-.74 1.655-1.654c0-.18-.036-.35-.089-.512a25.117 25.117 0 0 0 12.201-5.055c.077.152.172.297.299.426a1.656 1.656 0 1 0 2.107-2.533c.014-.014.028-.027.042-.043c.057.082.119.162.191.234a1.655 1.655 0 1 0 2.342-2.34a1.62 1.62 0 0 0-.426-.299a25.128 25.128 0 0 0 5.055-12.202c.161.053.331.089.511.089c.914 0 1.655-.741 1.655-1.654c0-.21-.043-.409-.114-.594a1.65 1.65 0 0 0 1.261.594a1.656 1.656 0 0 0 0-3.31M34.347 11.692a20.324 20.324 0 0 1 10.355 4.295c-.136.614-5.956 7.11-6.503 7.414a10.54 10.54 0 0 0-4.501-1.862c-.172-.602.311-9.32.649-9.847m-4.692 0c.337.526.819 9.244.646 9.847a10.55 10.55 0 0 0-4.499 1.862c-.547-.304-6.366-6.8-6.502-7.414a20.345 20.345 0 0 1 10.355-4.295m-13.668 7.609c.615.135 7.111 5.953 7.415 6.501a10.54 10.54 0 0 0-1.862 4.501c-.603.172-9.32-.311-9.847-.646a20.344 20.344 0 0 1 4.294-10.356m.001 25.399a20.341 20.341 0 0 1-4.295-10.354c.527-.337 9.244-.819 9.847-.647a10.557 10.557 0 0 0 1.862 4.499c-.304.548-6.798 6.365-7.414 6.502m13.669 7.607a20.306 20.306 0 0 1-10.356-4.295c.137-.615 5.955-7.108 6.503-7.412a10.54 10.54 0 0 0 4.498 1.861c.173.602-.307 9.318-.645 9.846M32 37a5.001 5.001 0 1 1 .002-9.998A5.001 5.001 0 0 1 32 37m2.345 15.307c-.338-.529-.818-9.243-.646-9.846a10.545 10.545 0 0 0 4.499-1.862c.548.304 6.366 6.8 6.502 7.415a20.342 20.342 0 0 1-10.355 4.293M48.014 44.7c-.615-.136-7.11-5.954-7.414-6.503a10.545 10.545 0 0 0 1.862-4.499c.603-.172 9.319.311 9.847.647A20.35 20.35 0 0 1 48.014 44.7m-5.552-14.397a10.54 10.54 0 0 0-1.862-4.501c.304-.548 6.8-6.366 7.414-6.503a20.343 20.343 0 0 1 4.295 10.357c-.527.336-9.245.819-9.847.647" fill="#ffffff"></path></g></svg>';
                                        } else if($row['religion'] == 'Others') {
                                            $religionSvg = '<svg version="1.1" width="18" height="18" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="115px" height="115px" viewBox="-3.2 -3.2 38.40 38.40" enable-background="new 0 0 32 32" xml:space="preserve" fill="#ffffff" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"><rect x="-3.2" y="-3.2" width="38.40" height="38.40" rx="0" fill="#464646" strokewidth="0"></rect></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path fill="#ffffff" d="M16,32c8.822,0,16-7.178,16-16S24.822,0,16,0S0,7.178,0,16S7.178,32,16,32z M7.71,3.51 c-0.877,2.364-1.313,4.809-1.246,7.287c0.05,1.798,0.357,3.599,0.917,5.355c0.435,1.36,1.003,2.655,1.691,3.848 c0.11,0.192,0.225,0.381,0.341,0.568c0.095,0.152,0.258,0.236,0.425,0.236c0.091,0,0.182-0.024,0.264-0.075 c0.234-0.146,0.307-0.454,0.161-0.688c-0.11-0.178-0.219-0.358-0.325-0.541c-0.651-1.131-1.191-2.359-1.604-3.651 c-0.531-1.667-0.823-3.376-0.87-5.079C7.393,8.162,7.88,5.587,8.937,3.056C8.986,2.936,9.038,2.818,9.09,2.7 C11.16,1.62,13.507,1,16,1c2.393,0,4.648,0.577,6.657,1.578c-2.48,0.423-4.809,1.267-6.919,2.563 c-1.531,0.939-2.938,2.107-4.179,3.471C10.597,9.667,9.76,10.808,9.072,12c-0.111,0.192-0.219,0.386-0.322,0.581 c-0.13,0.244-0.037,0.547,0.207,0.676c0.074,0.04,0.155,0.059,0.234,0.059c0.179,0,0.352-0.097,0.441-0.266 c0.098-0.184,0.199-0.367,0.305-0.55c0.652-1.131,1.447-2.212,2.36-3.215c1.179-1.294,2.513-2.401,3.964-3.293 c2.225-1.365,4.698-2.231,7.354-2.572c0.146-0.02,0.293-0.036,0.44-0.053c3.917,2.507,6.588,6.776,6.897,11.686 c-1.606-1.935-3.501-3.53-5.678-4.709c-1.582-0.857-3.297-1.491-5.097-1.884c-1.62-0.355-3.252-0.506-4.843-0.448 c-0.275,0.011-0.491,0.242-0.481,0.519c0.01,0.27,0.231,0.481,0.5,0.481c0.006,0,0.012,0,0.019,0 c1.496-0.056,3.054,0.088,4.593,0.425c1.707,0.373,3.334,0.975,4.833,1.786c2.295,1.244,4.281,2.953,5.958,5.151 c0.072,0.093,0.141,0.188,0.211,0.282c-0.215,4.934-2.808,9.258-6.677,11.834c0.877-2.364,1.313-4.809,1.246-7.287 c-0.05-1.798-0.357-3.599-0.917-5.355c-0.435-1.36-1.003-2.655-1.691-3.848c-0.11-0.192-0.225-0.381-0.341-0.568 c-0.146-0.235-0.455-0.305-0.688-0.161c-0.234,0.146-0.307,0.454-0.161,0.688c0.11,0.178,0.219,0.358,0.325,0.541 c0.651,1.131,1.191,2.359,1.604,3.651c0.531,1.667,0.823,3.376,0.87,5.079c0.071,2.607-0.416,5.183-1.473,7.714 c-0.05,0.119-0.101,0.238-0.153,0.356C20.84,30.38,18.493,31,16,31c-2.393,0-4.648-0.577-6.657-1.578 c2.479-0.423,4.809-1.267,6.919-2.563c1.533-0.941,2.939-2.109,4.179-3.471c0.963-1.056,1.8-2.196,2.487-3.389 c0.111-0.192,0.219-0.386,0.322-0.581c0.13-0.244,0.037-0.547-0.207-0.676c-0.242-0.13-0.547-0.036-0.676,0.207 c-0.098,0.184-0.199,0.367-0.305,0.55c-0.652,1.131-1.447,2.212-2.361,3.215c-1.176,1.293-2.51,2.4-3.963,3.293 c-2.225,1.365-4.698,2.231-7.354,2.572c-0.146,0.02-0.293,0.036-0.44,0.053c-3.917-2.507-6.588-6.776-6.897-11.686 c1.606,1.935,3.501,3.53,5.678,4.709c1.582,0.857,3.297,1.491,5.097,1.884C13.217,23.846,14.622,24,16,24 c0.223,0,0.443-0.004,0.665-0.012c0.275-0.011,0.491-0.242,0.481-0.519c-0.01-0.275-0.205-0.505-0.519-0.481 c-1.494,0.057-3.054-0.088-4.593-0.425c-1.707-0.373-3.334-0.975-4.833-1.786c-2.295-1.244-4.281-2.953-5.958-5.151 c-0.072-0.093-0.141-0.188-0.211-0.282C1.248,10.41,3.842,6.086,7.71,3.51z"></path> </g> </g></svg>';
                                        } else {
                                            $religionSvg = '<svg version="1.1" width="18" height="18" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="115px" height="115px" viewBox="-3.2 -3.2 38.40 38.40" enable-background="new 0 0 32 32" xml:space="preserve" fill="#ffffff" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"><rect x="-3.2" y="-3.2" width="38.40" height="38.40" rx="0" fill="#464646" strokewidth="0"></rect></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path fill="#ffffff" d="M16,32c8.822,0,16-7.178,16-16S24.822,0,16,0S0,7.178,0,16S7.178,32,16,32z M7.71,3.51 c-0.877,2.364-1.313,4.809-1.246,7.287c0.05,1.798,0.357,3.599,0.917,5.355c0.435,1.36,1.003,2.655,1.691,3.848 c0.11,0.192,0.225,0.381,0.341,0.568c0.095,0.152,0.258,0.236,0.425,0.236c0.091,0,0.182-0.024,0.264-0.075 c0.234-0.146,0.307-0.454,0.161-0.688c-0.11-0.178-0.219-0.358-0.325-0.541c-0.651-1.131-1.191-2.359-1.604-3.651 c-0.531-1.667-0.823-3.376-0.87-5.079C7.393,8.162,7.88,5.587,8.937,3.056C8.986,2.936,9.038,2.818,9.09,2.7 C11.16,1.62,13.507,1,16,1c2.393,0,4.648,0.577,6.657,1.578c-2.48,0.423-4.809,1.267-6.919,2.563 c-1.531,0.939-2.938,2.107-4.179,3.471C10.597,9.667,9.76,10.808,9.072,12c-0.111,0.192-0.219,0.386-0.322,0.581 c-0.13,0.244-0.037,0.547,0.207,0.676c0.074,0.04,0.155,0.059,0.234,0.059c0.179,0,0.352-0.097,0.441-0.266 c0.098-0.184,0.199-0.367,0.305-0.55c0.652-1.131,1.447-2.212,2.36-3.215c1.179-1.294,2.513-2.401,3.964-3.293 c2.225-1.365,4.698-2.231,7.354-2.572c0.146-0.02,0.293-0.036,0.44-0.053c3.917,2.507,6.588,6.776,6.897,11.686 c-1.606-1.935-3.501-3.53-5.678-4.709c-1.582-0.857-3.297-1.491-5.097-1.884c-1.62-0.355-3.252-0.506-4.843-0.448 c-0.275,0.011-0.491,0.242-0.481,0.519c0.01,0.27,0.231,0.481,0.5,0.481c0.006,0,0.012,0,0.019,0 c1.496-0.056,3.054,0.088,4.593,0.425c1.707,0.373,3.334,0.975,4.833,1.786c2.295,1.244,4.281,2.953,5.958,5.151 c0.072,0.093,0.141,0.188,0.211,0.282c-0.215,4.934-2.808,9.258-6.677,11.834c0.877-2.364,1.313-4.809,1.246-7.287 c-0.05-1.798-0.357-3.599-0.917-5.355c-0.435-1.36-1.003-2.655-1.691-3.848c-0.11-0.192-0.225-0.381-0.341-0.568 c-0.146-0.235-0.455-0.305-0.688-0.161c-0.234,0.146-0.307,0.454-0.161,0.688c0.11,0.178,0.219,0.358,0.325,0.541 c0.651,1.131,1.191,2.359,1.604,3.651c0.531,1.667,0.823,3.376,0.87,5.079c0.071,2.607-0.416,5.183-1.473,7.714 c-0.05,0.119-0.101,0.238-0.153,0.356C20.84,30.38,18.493,31,16,31c-2.393,0-4.648-0.577-6.657-1.578 c2.479-0.423,4.809-1.267,6.919-2.563c1.533-0.941,2.939-2.109,4.179-3.471c0.963-1.056,1.8-2.196,2.487-3.389 c0.111-0.192,0.219-0.386,0.322-0.581c0.13-0.244,0.037-0.547-0.207-0.676c-0.242-0.13-0.547-0.036-0.676,0.207 c-0.098,0.184-0.199,0.367-0.305,0.55c-0.652,1.131-1.447,2.212-2.361,3.215c-1.176,1.293-2.51,2.4-3.963,3.293 c-2.225,1.365-4.698,2.231-7.354,2.572c-0.146,0.02-0.293,0.036-0.44,0.053c-3.917-2.507-6.588-6.776-6.897-11.686 c1.606,1.935,3.501,3.53,5.678,4.709c1.582,0.857,3.297,1.491,5.097,1.884C13.217,23.846,14.622,24,16,24 c0.223,0,0.443-0.004,0.665-0.012c0.275-0.011,0.491-0.242,0.481-0.519c-0.01-0.275-0.205-0.505-0.519-0.481 c-1.494,0.057-3.054-0.088-4.593-0.425c-1.707-0.373-3.334-0.975-4.833-1.786c-2.295-1.244-4.281-2.953-5.958-5.151 c-0.072-0.093-0.141-0.188-0.211-0.282C1.248,10.41,3.842,6.086,7.71,3.51z"></path> </g> </g></svg>';
                                        }

                                    ?>
                                    
                                    <?php echo $religionSvg; ?>
                                
                                    <span><?php echo ($row['religion'] == 'Christianity') ? 'Christian' : $row['religion']; ?></span>
                                </li>
                            <?php endif; ?>
                            
                            <?php if (!empty($row['university']) && trim(str_replace(['[', ']', '"'], '', $row['university'])) !== ''): ?>
                                <li class="mb-2">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_1133_823)">
                                            <path d="M8.82239 1.82617L0.5625 5.68079L2.76514 6.67198V8.54422C2.10435 8.76448 1.66382 9.42527 1.66382 10.0861C1.66382 10.7469 2.10435 11.4076 2.76514 11.6279V11.738L1.77395 14.0508C1.44356 15.042 1.66382 16.1433 3.3158 16.1433C4.96778 16.1433 5.18804 15.042 4.85764 14.0508L3.86646 11.738C4.52725 11.4076 4.96778 10.857 4.96778 10.0861C4.96778 9.31514 4.52725 8.76448 3.86646 8.54422V7.22264L8.82239 9.53541L17.0823 5.68079L8.82239 1.82617ZM13.6682 8.98475L8.71226 11.1874L6.0691 9.97593V10.0861C6.0691 10.857 5.7387 11.5178 5.18804 12.0684L5.84883 13.6103V13.7204C5.95896 14.1609 6.0691 14.6015 5.95896 15.042C6.72989 15.3724 7.61094 15.5927 8.71226 15.5927C12.3466 15.5927 13.6682 13.39 13.6682 12.2887V8.98475Z" fill="white" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_1133_823">
                                                <rect width="16.5198" height="16.5198" fill="white" transform="translate(0.5625 0.724609)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <span><?php echo str_replace(['[', ']', '"'], '', $row['university']); ?></span>
                                </li>
                            <?php endif; ?>

                            <?php if (!empty($row['interest']) && trim(str_replace(['[', ']', '"'], '', $row['interest'])) !== ''): ?>
                                <li class="mb-2">
                                    <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M14.5818 12.2294C14.581 12.2624 14.5777 12.2953 14.5722 12.3278C14.5867 12.4025 14.5845 12.4795 14.5658 12.5533C14.547 12.6271 14.5122 12.6958 14.4638 12.7546C14.4154 12.8133 14.3546 12.8606 14.2857 12.8931C14.2169 12.9256 14.1417 12.9424 14.0656 12.9425H4.42902C4.31603 12.9425 4.20415 12.9647 4.09976 13.008C3.99537 13.0512 3.90052 13.1146 3.82063 13.1945C3.74073 13.2744 3.67735 13.3692 3.63411 13.4736C3.59087 13.578 3.56862 13.6899 3.56862 13.8029C3.56862 13.9159 3.59087 14.0277 3.63411 14.1321C3.67735 14.2365 3.74073 14.3314 3.82063 14.4113C3.90052 14.4912 3.99537 14.5545 4.09976 14.5978C4.20415 14.641 4.31603 14.6633 4.42902 14.6633H14.0656C14.2025 14.6633 14.3338 14.7177 14.4306 14.8145C14.5274 14.9113 14.5818 15.0426 14.5818 15.1795C14.5818 15.3164 14.5274 15.4477 14.4306 15.5446C14.3338 15.6414 14.2025 15.6958 14.0656 15.6958H4.42902C3.927 15.6958 3.44553 15.4963 3.09055 15.1413C2.73556 14.7864 2.53613 14.3049 2.53613 13.8029V4.16633C2.53613 3.6643 2.73556 3.18284 3.09055 2.82785C3.44553 2.47287 3.927 2.27344 4.42902 2.27344H13.6526C14.1661 2.27344 14.5818 2.68919 14.5818 3.20268V12.2294ZM6.494 5.02674C6.35708 5.02674 6.22577 5.08112 6.12896 5.17794C6.03214 5.27475 5.97775 5.40606 5.97775 5.54298C5.97775 5.67989 6.03214 5.8112 6.12896 5.90802C6.22577 6.00483 6.35708 6.05922 6.494 6.05922H10.6239C10.7609 6.05922 10.8922 6.00483 10.989 5.90802C11.0858 5.8112 11.1402 5.67989 11.1402 5.54298C11.1402 5.40606 11.0858 5.27475 10.989 5.17794C10.8922 5.08112 10.7609 5.02674 10.6239 5.02674H6.494Z" fill="white" />
                                    </svg>
                                    <span>
                                        <?php 
                                            $interest = json_decode($row['interest'], true);
                                            if (is_array($interest)) {
                                                echo implode(', ', $interest);
                                            } else {
                                                echo $row['interest'];
                                            }
                                        ?>
                                    </span>
                                </li>
                            <?php endif; ?>

                            <?php if (!empty($row['organization']) && trim(str_replace(['[', ']', '"'], '', $row['organization'])) !== ''): ?>
                                <li class="mb-2">
                                    <svg width="17" height="18" version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 64 64" enable-background="new 0 0 64 64" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill="#ffffff" d="M56,0H8C5.789,0,4,1.789,4,4v56c0,2.211,1.789,4,4,4h20V48h8v16h20c2.211,0,4-1.789,4-4V4 C60,1.789,58.211,0,56,0z M28,40h-8v-8h8V40z M28,24h-8v-8h8V24z M44,40h-8v-8h8V40z M44,24h-8v-8h8V24z"></path> </g></svg>
                                    <span>
                                        <?php 
                                            $organization = json_decode($row['organization'], true);
                                            if (is_array($organization)) {
                                                echo implode(', ', $organization);
                                            } else {
                                                echo $row['organization'];
                                            }
                                        ?>
                                    </span>
                                </li>
                            <?php endif; ?>

                            <?php if (!empty($row['Demographic']) && trim(str_replace(['[', ']', '"'], '', $row['Demographic'])) !== ''): ?>
                                <li class="mb-2">
                                    <svg width="17" height="18" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="#ffffff" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.111 4.663A2 2 0 1 1 6.89 1.337a2 2 0 0 1 2.222 3.326zm-.555-2.494A1 1 0 1 0 7.444 3.83a1 1 0 0 0 1.112-1.66zm2.61.03a1.494 1.494 0 0 1 1.895.188 1.513 1.513 0 0 1-.487 2.46 1.492 1.492 0 0 1-1.635-.326 1.512 1.512 0 0 1 .228-2.321zm.48 1.61a.499.499 0 1 0 .705-.708.509.509 0 0 0-.351-.15.499.499 0 0 0-.5.503.51.51 0 0 0 .146.356zM3.19 12.487H5v1.005H3.19a1.197 1.197 0 0 1-.842-.357 1.21 1.21 0 0 1-.348-.85v-1.81a.997.997 0 0 1-.71-.332A1.007 1.007 0 0 1 1 9.408V7.226c.003-.472.19-.923.52-1.258.329-.331.774-.52 1.24-.523H4.6a2.912 2.912 0 0 0-.55 1.006H2.76a.798.798 0 0 0-.54.232.777.777 0 0 0-.22.543v2.232h1v2.826a.202.202 0 0 0 .05.151.24.24 0 0 0 .14.05zm7.3-6.518a1.765 1.765 0 0 0-1.25-.523H6.76a1.765 1.765 0 0 0-1.24.523c-.33.335-.517.786-.52 1.258v3.178a1.06 1.06 0 0 0 .29.734 1 1 0 0 0 .71.332v2.323a1.202 1.202 0 0 0 .35.855c.18.168.407.277.65.312h2a1.15 1.15 0 0 0 1-1.167V11.47a.997.997 0 0 0 .71-.332 1.006 1.006 0 0 0 .29-.734V7.226a1.8 1.8 0 0 0-.51-1.258zM10 10.454H9v3.34a.202.202 0 0 1-.06.14.17.17 0 0 1-.14.06H7.19a.21.21 0 0 1-.2-.2v-3.34H6V7.226c0-.203.079-.398.22-.543a.798.798 0 0 1 .54-.232h2.48a.778.778 0 0 1 .705.48.748.748 0 0 1 .055.295v3.228zm2.81 3.037H11v-1.005h1.8a.24.24 0 0 0 .14-.05.2.2 0 0 0 .06-.152V9.458h1V7.226a.777.777 0 0 0-.22-.543.798.798 0 0 0-.54-.232h-1.29a2.91 2.91 0 0 0-.55-1.006h1.84a1.77 1.77 0 0 1 1.24.523c.33.335.517.786.52 1.258v2.182c0 .273-.103.535-.289.733-.186.199-.44.318-.711.333v1.81c0 .319-.125.624-.348.85a1.197 1.197 0 0 1-.842.357zM4 1.945a1.494 1.494 0 0 0-1.386.932A1.517 1.517 0 0 0 2.94 4.52 1.497 1.497 0 0 0 5.5 3.454c0-.4-.158-.784-.44-1.067A1.496 1.496 0 0 0 4 1.945zm0 2.012a.499.499 0 0 1-.5-.503.504.504 0 0 1 .5-.503.509.509 0 0 1 .5.503.504.504 0 0 1-.5.503z"></path></g></svg>
                                    <span>
                                        <?php 
                                            $Demographic = json_decode($row['Demographic'], true);
                                            if (is_array($Demographic)) {
                                                echo implode(', ', $Demographic);
                                            } else {
                                                echo $row['Demographic'];
                                            }
                                        ?>
                                    </span>
                                </li>
                            <?php endif; ?>
                        </ul>
                        <!--<div class="see_more_btn d-flex  justify-content-center">-->
                        <!--    <a href="fundraiser.php">See More...</a>-->
                        <!--</div>-->
                        <div class="row pt-3 fundraiser-bills-row">
                                <div class="col-12 ">    
                            <!--<div class="col-xxl-6 col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">-->
                                <div class="fund_raisers_grid_item_medical_icons_wrapper" style="display:none;">
                                    <span class="fund_raisers_grid_item_medical_icons_title"><?php echo $rows['what_best_desc']; ?>:</span>
                                    <span class="fund_raisers_grid_item_medical_icon">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.66 2.66602H22.34C23.8853 2.66602 24.6573 2.66602 25.2813 2.88335C25.8694 3.09231 26.4015 3.43383 26.8364 3.88146C27.2714 4.32909 27.5974 4.87081 27.7893 5.46468C28 6.10735 28 6.90202 28 8.49268V27.1647C28 28.3087 26.6867 28.9167 25.856 28.1567C25.623 27.9413 25.3173 27.8218 25 27.8218C24.6827 27.8218 24.377 27.9413 24.144 28.1567L23.5 28.746C23.0917 29.1236 22.5561 29.3333 22 29.3333C21.4439 29.3333 20.9083 29.1236 20.5 28.746C20.0917 28.3685 19.5561 28.1588 19 28.1588C18.4439 28.1588 17.9083 28.3685 17.5 28.746C17.0917 29.1236 16.5561 29.3333 16 29.3333C15.4439 29.3333 14.9083 29.1236 14.5 28.746C14.0917 28.3685 13.5561 28.1588 13 28.1588C12.4439 28.1588 11.9083 28.3685 11.5 28.746C11.0917 29.1236 10.5561 29.3333 10 29.3333C9.44391 29.3333 8.90828 29.1236 8.5 28.746L7.856 28.1567C7.62295 27.9413 7.3173 27.8218 7 27.8218C6.6827 27.8218 6.37705 27.9413 6.144 28.1567C5.31333 28.9167 4 28.3087 4 27.1647V8.49268C4 6.90202 4 6.10602 4.21067 5.46602C4.61067 4.24868 5.53733 3.29402 6.71867 2.88335C7.34267 2.66602 8.11467 2.66602 9.66 2.66602ZM9.33333 8.99935C9.06812 8.99935 8.81376 9.10471 8.62623 9.29224C8.43869 9.47978 8.33333 9.73413 8.33333 9.99935C8.33333 10.2646 8.43869 10.5189 8.62623 10.7065C8.81376 10.894 9.06812 10.9993 9.33333 10.9993H10C10.2652 10.9993 10.5196 10.894 10.7071 10.7065C10.8946 10.5189 11 10.2646 11 9.99935C11 9.73413 10.8946 9.47978 10.7071 9.29224C10.5196 9.10471 10.2652 8.99935 10 8.99935H9.33333ZM14 8.99935C13.7348 8.99935 13.4804 9.10471 13.2929 9.29224C13.1054 9.47978 13 9.73413 13 9.99935C13 10.2646 13.1054 10.5189 13.2929 10.7065C13.4804 10.894 13.7348 10.9993 14 10.9993H22.6667C22.9319 10.9993 23.1862 10.894 23.3738 10.7065C23.5613 10.5189 23.6667 10.2646 23.6667 9.99935C23.6667 9.73413 23.5613 9.47978 23.3738 9.29224C23.1862 9.10471 22.9319 8.99935 22.6667 8.99935H14ZM9.33333 13.666C9.06812 13.666 8.81376 13.7714 8.62623 13.9589C8.43869 14.1464 8.33333 14.4008 8.33333 14.666C8.33333 14.9312 8.43869 15.1856 8.62623 15.3731C8.81376 15.5607 9.06812 15.666 9.33333 15.666H10C10.2652 15.666 10.5196 15.5607 10.7071 15.3731C10.8946 15.1856 11 14.9312 11 14.666C11 14.4008 10.8946 14.1464 10.7071 13.9589C10.5196 13.7714 10.2652 13.666 10 13.666H9.33333ZM14 13.666C13.7348 13.666 13.4804 13.7714 13.2929 13.9589C13.1054 14.1464 13 14.4008 13 14.666C13 14.9312 13.1054 15.1856 13.2929 15.3731C13.4804 15.5607 13.7348 15.666 14 15.666H22.6667C22.9319 15.666 23.1862 15.5607 23.3738 15.3731C23.5613 15.1856 23.6667 14.9312 23.6667 14.666C23.6667 14.4008 23.5613 14.1464 23.3738 13.9589C23.1862 13.7714 22.9319 13.666 22.6667 13.666H14ZM9.33333 18.3327C9.06812 18.3327 8.81376 18.438 8.62623 18.6256C8.43869 18.8131 8.33333 19.0675 8.33333 19.3327C8.33333 19.5979 8.43869 19.8523 8.62623 20.0398C8.81376 20.2273 9.06812 20.3327 9.33333 20.3327H10C10.2652 20.3327 10.5196 20.2273 10.7071 20.0398C10.8946 19.8523 11 19.5979 11 19.3327C11 19.0675 10.8946 18.8131 10.7071 18.6256C10.5196 18.438 10.2652 18.3327 10 18.3327H9.33333ZM14 18.3327C13.7348 18.3327 13.4804 18.438 13.2929 18.6256C13.1054 18.8131 13 19.0675 13 19.3327C13 19.5979 13.1054 19.8523 13.2929 20.0398C13.4804 20.2273 13.7348 20.3327 14 20.3327H22.6667C22.9319 20.3327 23.1862 20.2273 23.3738 20.0398C23.5613 19.8523 23.6667 19.5979 23.6667 19.3327C23.6667 19.0675 23.5613 18.8131 23.3738 18.6256C23.1862 18.438 22.9319 18.3327 22.6667 18.3327H14Z" fill="black"></path>
                                            <path d="M13.333 5.58941C13.3923 5.59168 13.4698 5.59395 13.5655 5.59622C13.6613 5.59849 13.757 5.59963 13.8527 5.59963C13.9622 5.59963 14.0682 5.59849 14.1707 5.59622C14.2733 5.59395 14.3463 5.59282 14.3896 5.59282C14.6722 5.59282 14.8831 5.64277 15.0222 5.74267C15.1635 5.84257 15.2342 5.97085 15.2342 6.12751C15.2342 6.20698 15.2102 6.28758 15.1624 6.36932C15.1145 6.45106 15.0404 6.52371 14.9401 6.58728C14.8398 6.65086 14.7099 6.6974 14.5503 6.72692V6.73373C14.7646 6.74962 14.9344 6.78822 15.0598 6.84952C15.1851 6.91083 15.2752 6.98462 15.3299 7.07089C15.3846 7.15717 15.412 7.24686 15.412 7.33994C15.412 7.48298 15.3744 7.60332 15.2991 7.70095C15.2239 7.79858 15.1156 7.8735 14.9743 7.92573C14.833 7.97568 14.6643 8.00065 14.4682 8.00065C14.4135 8.00065 14.3349 7.99952 14.2323 7.99725C14.1297 7.9927 14.0055 7.99043 13.8596 7.99043C13.7593 7.99043 13.6613 7.99157 13.5655 7.99384C13.4698 7.99384 13.3923 7.99611 13.333 8.00065V7.93254C13.406 7.928 13.4607 7.91891 13.4971 7.90529C13.5336 7.89167 13.5575 7.86442 13.5689 7.82355C13.5826 7.78269 13.5895 7.72138 13.5895 7.63965V5.95042C13.5895 5.86641 13.5826 5.80511 13.5689 5.76651C13.5575 5.72564 13.5325 5.69839 13.4937 5.68477C13.4572 5.66888 13.4037 5.6598 13.333 5.65753V5.58941ZM14.3451 5.65753C14.2562 5.65753 14.1981 5.67683 14.1707 5.71542C14.1457 5.75402 14.1331 5.83235 14.1331 5.95042V7.63965C14.1331 7.71911 14.1388 7.77928 14.1502 7.82015C14.1639 7.86102 14.1867 7.88826 14.2186 7.90189C14.2528 7.91551 14.303 7.92232 14.3691 7.92232C14.5332 7.92232 14.6529 7.87123 14.7281 7.76906C14.8056 7.66462 14.8444 7.51704 14.8444 7.32632C14.8444 7.1515 14.7999 7.0164 14.711 6.92104C14.6244 6.82568 14.4796 6.778 14.2767 6.778H13.9861C13.9861 6.778 13.9861 6.76892 13.9861 6.75076C13.9861 6.73032 13.9861 6.72011 13.9861 6.72011H14.2802C14.3873 6.72011 14.4694 6.69513 14.5264 6.64518C14.5833 6.59296 14.6232 6.52485 14.646 6.44084C14.6688 6.35456 14.6802 6.26261 14.6802 6.16498C14.6802 5.99696 14.654 5.87095 14.6016 5.78694C14.5492 5.70067 14.4637 5.65753 14.3451 5.65753Z" fill="white"></path>
                                            <path d="M16.034 5.36123C16.1298 5.36123 16.205 5.38507 16.2597 5.43275C16.3167 5.47816 16.3452 5.54173 16.3452 5.62347C16.3452 5.70521 16.3167 5.76991 16.2597 5.81759C16.205 5.863 16.1298 5.88571 16.034 5.88571C15.9383 5.88571 15.8619 5.863 15.8049 5.81759C15.7502 5.76991 15.7229 5.70521 15.7229 5.62347C15.7229 5.54173 15.7502 5.47816 15.8049 5.43275C15.8619 5.38507 15.9383 5.36123 16.034 5.36123ZM16.3007 6.20244V7.68392C16.3007 7.77928 16.3167 7.84399 16.3486 7.87805C16.3828 7.9121 16.4398 7.92913 16.5196 7.92913V8.00065C16.4785 7.99838 16.4147 7.99611 16.3281 7.99384C16.2415 7.9893 16.1537 7.98703 16.0648 7.98703C15.9759 7.98703 15.8858 7.9893 15.7947 7.99384C15.7035 7.99611 15.6351 7.99838 15.5895 8.00065V7.92913C15.6693 7.92913 15.7251 7.9121 15.757 7.87805C15.7912 7.84399 15.8083 7.77928 15.8083 7.68392V6.61112C15.8083 6.50895 15.7924 6.43403 15.7605 6.38635C15.7308 6.3364 15.6738 6.31142 15.5895 6.31142V6.2399C15.6624 6.24671 15.7331 6.25012 15.8015 6.25012C15.8972 6.25012 15.9861 6.24671 16.0682 6.2399C16.1526 6.23082 16.2301 6.21833 16.3007 6.20244Z" fill="white"></path>
                                            <path d="M17.3656 5.33398V7.68392C17.3656 7.77928 17.3816 7.84399 17.4135 7.87805C17.4477 7.9121 17.5047 7.92913 17.5844 7.92913V8.00065C17.5411 7.99838 17.4762 7.99611 17.3895 7.99384C17.3029 7.9893 17.2152 7.98703 17.1263 7.98703C17.0373 7.98703 16.9473 7.9893 16.8561 7.99384C16.7672 7.99611 16.7 7.99838 16.6544 8.00065V7.92913C16.7342 7.92913 16.79 7.9121 16.8219 7.87805C16.8561 7.84399 16.8732 7.77928 16.8732 7.68392V5.74267C16.8732 5.6405 16.8573 5.56557 16.8254 5.51789C16.7957 5.46794 16.7387 5.44297 16.6544 5.44297V5.37145C16.7273 5.37826 16.798 5.38166 16.8664 5.38166C16.9598 5.38166 17.0487 5.37826 17.1331 5.37145C17.2174 5.36237 17.2949 5.34988 17.3656 5.33398Z" fill="white"></path>
                                            <path d="M18.4475 5.33398V7.68392C18.4475 7.77928 18.4635 7.84399 18.4954 7.87805C18.5296 7.9121 18.5866 7.92913 18.6663 7.92913V8.00065C18.623 7.99838 18.5581 7.99611 18.4714 7.99384C18.3848 7.9893 18.2971 7.98703 18.2082 7.98703C18.1192 7.98703 18.0292 7.9893 17.938 7.99384C17.8491 7.99611 17.7819 7.99838 17.7363 8.00065V7.92913C17.8161 7.92913 17.8719 7.9121 17.9038 7.87805C17.938 7.84399 17.9551 7.77928 17.9551 7.68392V5.74267C17.9551 5.6405 17.9392 5.56557 17.9072 5.51789C17.8776 5.46794 17.8206 5.44297 17.7363 5.44297V5.37145C17.8092 5.37826 17.8799 5.38166 17.9483 5.38166C18.0417 5.38166 18.1306 5.37826 18.215 5.37145C18.2993 5.36237 18.3768 5.34988 18.4475 5.33398Z" fill="white"></path>
                                        </svg>
                                    </span>
                                    <span class="fund_raisers_grid_item_medical_icon">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.3" fill-rule="evenodd" clip-rule="evenodd" d="M9.66 2.66602H22.34C23.8853 2.66602 24.6573 2.66602 25.2813 2.88335C25.8694 3.09231 26.4015 3.43383 26.8364 3.88146C27.2714 4.32909 27.5974 4.87081 27.7893 5.46468C28 6.10735 28 6.90202 28 8.49268V27.1647C28 28.3087 26.6867 28.9167 25.856 28.1567C25.623 27.9413 25.3173 27.8218 25 27.8218C24.6827 27.8218 24.377 27.9413 24.144 28.1567L23.5 28.746C23.0917 29.1236 22.5561 29.3333 22 29.3333C21.4439 29.3333 20.9083 29.1236 20.5 28.746C20.0917 28.3685 19.5561 28.1588 19 28.1588C18.4439 28.1588 17.9083 28.3685 17.5 28.746C17.0917 29.1236 16.5561 29.3333 16 29.3333C15.4439 29.3333 14.9083 29.1236 14.5 28.746C14.0917 28.3685 13.5561 28.1588 13 28.1588C12.4439 28.1588 11.9083 28.3685 11.5 28.746C11.0917 29.1236 10.5561 29.3333 10 29.3333C9.44391 29.3333 8.90828 29.1236 8.5 28.746L7.856 28.1567C7.62295 27.9413 7.3173 27.8218 7 27.8218C6.6827 27.8218 6.37705 27.9413 6.144 28.1567C5.31333 28.9167 4 28.3087 4 27.1647V8.49268C4 6.90202 4 6.10602 4.21067 5.46602C4.61067 4.24868 5.53733 3.29402 6.71867 2.88335C7.34267 2.66602 8.11467 2.66602 9.66 2.66602ZM9.33333 8.99935C9.06812 8.99935 8.81376 9.10471 8.62623 9.29224C8.43869 9.47978 8.33333 9.73413 8.33333 9.99935C8.33333 10.2646 8.43869 10.5189 8.62623 10.7065C8.81376 10.894 9.06812 10.9993 9.33333 10.9993H10C10.2652 10.9993 10.5196 10.894 10.7071 10.7065C10.8946 10.5189 11 10.2646 11 9.99935C11 9.73413 10.8946 9.47978 10.7071 9.29224C10.5196 9.10471 10.2652 8.99935 10 8.99935H9.33333ZM14 8.99935C13.7348 8.99935 13.4804 9.10471 13.2929 9.29224C13.1054 9.47978 13 9.73413 13 9.99935C13 10.2646 13.1054 10.5189 13.2929 10.7065C13.4804 10.894 13.7348 10.9993 14 10.9993H22.6667C22.9319 10.9993 23.1862 10.894 23.3738 10.7065C23.5613 10.5189 23.6667 10.2646 23.6667 9.99935C23.6667 9.73413 23.5613 9.47978 23.3738 9.29224C23.1862 9.10471 22.9319 8.99935 22.6667 8.99935H14ZM9.33333 13.666C9.06812 13.666 8.81376 13.7714 8.62623 13.9589C8.43869 14.1464 8.33333 14.4008 8.33333 14.666C8.33333 14.9312 8.43869 15.1856 8.62623 15.3731C8.81376 15.5607 9.06812 15.666 9.33333 15.666H10C10.2652 15.666 10.5196 15.5607 10.7071 15.3731C10.8946 15.1856 11 14.9312 11 14.666C11 14.4008 10.8946 14.1464 10.7071 13.9589C10.5196 13.7714 10.2652 13.666 10 13.666H9.33333ZM14 13.666C13.7348 13.666 13.4804 13.7714 13.2929 13.9589C13.1054 14.1464 13 14.4008 13 14.666C13 14.9312 13.1054 15.1856 13.2929 15.3731C13.4804 15.5607 13.7348 15.666 14 15.666H22.6667C22.9319 15.666 23.1862 15.5607 23.3738 15.3731C23.5613 15.1856 23.6667 14.9312 23.6667 14.666C23.6667 14.4008 23.5613 14.1464 23.3738 13.9589C23.1862 13.7714 22.9319 13.666 22.6667 13.666H14ZM9.33333 18.3327C9.06812 18.3327 8.81376 18.438 8.62623 18.6256C8.43869 18.8131 8.33333 19.0675 8.33333 19.3327C8.33333 19.5979 8.43869 19.8523 8.62623 20.0398C8.81376 20.2273 9.06812 20.3327 9.33333 20.3327H10C10.2652 20.3327 10.5196 20.2273 10.7071 20.0398C10.8946 19.8523 11 19.5979 11 19.3327C11 19.0675 10.8946 18.8131 10.7071 18.6256C10.5196 18.438 10.2652 18.3327 10 18.3327H9.33333ZM14 18.3327C13.7348 18.3327 13.4804 18.438 13.2929 18.6256C13.1054 18.8131 13 19.0675 13 19.3327C13 19.5979 13.1054 19.8523 13.2929 20.0398C13.4804 20.2273 13.7348 20.3327 14 20.3327H22.6667C22.9319 20.3327 23.1862 20.2273 23.3738 20.0398C23.5613 19.8523 23.6667 19.5979 23.6667 19.3327C23.6667 19.0675 23.5613 18.8131 23.3738 18.6256C23.1862 18.438 22.9319 18.3327 22.6667 18.3327H14Z" fill="black"></path>
                                            <g opacity="0.3">
                                                <path d="M13.333 5.58941C13.3923 5.59168 13.4698 5.59395 13.5655 5.59622C13.6613 5.59849 13.757 5.59963 13.8527 5.59963C13.9622 5.59963 14.0682 5.59849 14.1707 5.59622C14.2733 5.59395 14.3463 5.59282 14.3896 5.59282C14.6722 5.59282 14.8831 5.64277 15.0222 5.74267C15.1635 5.84257 15.2342 5.97085 15.2342 6.12751C15.2342 6.20698 15.2102 6.28758 15.1624 6.36932C15.1145 6.45106 15.0404 6.52371 14.9401 6.58728C14.8398 6.65086 14.7099 6.6974 14.5503 6.72692V6.73373C14.7646 6.74962 14.9344 6.78822 15.0598 6.84952C15.1851 6.91083 15.2752 6.98462 15.3299 7.07089C15.3846 7.15717 15.412 7.24686 15.412 7.33994C15.412 7.48298 15.3744 7.60332 15.2991 7.70095C15.2239 7.79858 15.1156 7.8735 14.9743 7.92573C14.833 7.97568 14.6643 8.00065 14.4682 8.00065C14.4135 8.00065 14.3349 7.99952 14.2323 7.99725C14.1297 7.9927 14.0055 7.99043 13.8596 7.99043C13.7593 7.99043 13.6613 7.99157 13.5655 7.99384C13.4698 7.99384 13.3923 7.99611 13.333 8.00065V7.93254C13.406 7.928 13.4607 7.91891 13.4971 7.90529C13.5336 7.89167 13.5575 7.86442 13.5689 7.82355C13.5826 7.78269 13.5895 7.72138 13.5895 7.63965V5.95042C13.5895 5.86641 13.5826 5.80511 13.5689 5.76651C13.5575 5.72564 13.5325 5.69839 13.4937 5.68477C13.4572 5.66888 13.4037 5.6598 13.333 5.65753V5.58941ZM14.3451 5.65753C14.2562 5.65753 14.1981 5.67683 14.1707 5.71542C14.1457 5.75402 14.1331 5.83235 14.1331 5.95042V7.63965C14.1331 7.71911 14.1388 7.77928 14.1502 7.82015C14.1639 7.86102 14.1867 7.88826 14.2186 7.90189C14.2528 7.91551 14.303 7.92232 14.3691 7.92232C14.5332 7.92232 14.6529 7.87123 14.7281 7.76906C14.8056 7.66462 14.8444 7.51704 14.8444 7.32632C14.8444 7.1515 14.7999 7.0164 14.711 6.92104C14.6244 6.82568 14.4796 6.778 14.2767 6.778H13.9861C13.9861 6.778 13.9861 6.76892 13.9861 6.75076C13.9861 6.73032 13.9861 6.72011 13.9861 6.72011H14.2802C14.3873 6.72011 14.4694 6.69513 14.5264 6.64518C14.5833 6.59296 14.6232 6.52485 14.646 6.44084C14.6688 6.35456 14.6802 6.26261 14.6802 6.16498C14.6802 5.99696 14.654 5.87095 14.6016 5.78694C14.5492 5.70067 14.4637 5.65753 14.3451 5.65753Z" fill="white"></path>
                                                <path d="M16.034 5.36123C16.1298 5.36123 16.205 5.38507 16.2597 5.43275C16.3167 5.47816 16.3452 5.54173 16.3452 5.62347C16.3452 5.70521 16.3167 5.76991 16.2597 5.81759C16.205 5.863 16.1298 5.88571 16.034 5.88571C15.9383 5.88571 15.8619 5.863 15.8049 5.81759C15.7502 5.76991 15.7229 5.70521 15.7229 5.62347C15.7229 5.54173 15.7502 5.47816 15.8049 5.43275C15.8619 5.38507 15.9383 5.36123 16.034 5.36123ZM16.3007 6.20244V7.68392C16.3007 7.77928 16.3167 7.84399 16.3486 7.87805C16.3828 7.9121 16.4398 7.92913 16.5196 7.92913V8.00065C16.4785 7.99838 16.4147 7.99611 16.3281 7.99384C16.2415 7.9893 16.1537 7.98703 16.0648 7.98703C15.9759 7.98703 15.8858 7.9893 15.7947 7.99384C15.7035 7.99611 15.6351 7.99838 15.5895 8.00065V7.92913C15.6693 7.92913 15.7251 7.9121 15.757 7.87805C15.7912 7.84399 15.8083 7.77928 15.8083 7.68392V6.61112C15.8083 6.50895 15.7924 6.43403 15.7605 6.38635C15.7308 6.3364 15.6738 6.31142 15.5895 6.31142V6.2399C15.6624 6.24671 15.7331 6.25012 15.8015 6.25012C15.8972 6.25012 15.9861 6.24671 16.0682 6.2399C16.1526 6.23082 16.2301 6.21833 16.3007 6.20244Z" fill="white"></path>
                                                <path d="M17.3656 5.33398V7.68392C17.3656 7.77928 17.3816 7.84399 17.4135 7.87805C17.4477 7.9121 17.5047 7.92913 17.5844 7.92913V8.00065C17.5411 7.99838 17.4762 7.99611 17.3895 7.99384C17.3029 7.9893 17.2152 7.98703 17.1263 7.98703C17.0373 7.98703 16.9473 7.9893 16.8561 7.99384C16.7672 7.99611 16.7 7.99838 16.6544 8.00065V7.92913C16.7342 7.92913 16.79 7.9121 16.8219 7.87805C16.8561 7.84399 16.8732 7.77928 16.8732 7.68392V5.74267C16.8732 5.6405 16.8573 5.56557 16.8254 5.51789C16.7957 5.46794 16.7387 5.44297 16.6544 5.44297V5.37145C16.7273 5.37826 16.798 5.38166 16.8664 5.38166C16.9598 5.38166 17.0487 5.37826 17.1331 5.37145C17.2174 5.36237 17.2949 5.34988 17.3656 5.33398Z" fill="white"></path>
                                                <path d="M18.4475 5.33398V7.68392C18.4475 7.77928 18.4635 7.84399 18.4954 7.87805C18.5296 7.9121 18.5866 7.92913 18.6663 7.92913V8.00065C18.623 7.99838 18.5581 7.99611 18.4714 7.99384C18.3848 7.9893 18.2971 7.98703 18.2082 7.98703C18.1192 7.98703 18.0292 7.9893 17.938 7.99384C17.8491 7.99611 17.7819 7.99838 17.7363 8.00065V7.92913C17.8161 7.92913 17.8719 7.9121 17.9038 7.87805C17.938 7.84399 17.9551 7.77928 17.9551 7.68392V5.74267C17.9551 5.6405 17.9392 5.56557 17.9072 5.51789C17.8776 5.46794 17.8206 5.44297 17.7363 5.44297V5.37145C17.8092 5.37826 17.8799 5.38166 17.9483 5.38166C18.0417 5.38166 18.1306 5.37826 18.215 5.37145C18.2993 5.36237 18.3768 5.34988 18.4475 5.33398Z" fill="white"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                            <?php 
                            
                                    $sqlQuery="SELECT * FROM `fund_raise_application_billinfo` where `application_id`='".$rows['id']."'";
                                    $sqlResult=mysqli_query($conn,$sqlQuery);
                                    $counter = 1;
                                    // echo "<pre>"; print_r($resultRows);
                                    
                            
                            ?>
                                <div class="col-12 ">
                            <!--<div class="col-xxl-12 col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">-->
                                <!--<div style="margin-bottom:10px;">-->
                                <!--    <div style="font-weight:600; font-size:16px; color:#333;">-->
                                <!--        Bill 1: Living Expenses (Home: Mortgage) - -->
                                <!--        <span style="color:#000; font-weight:700;">$2,314</span>-->
                                <!--    </div>-->
                                <!--    <div style="font-size:14px; color:#6c6c6c; margin-left:10px;">-->
                                <!--        --- Coverage Period: 2 months-->
                                <!--    </div>-->
                                <!--</div>-->
                                
                                <!--<div style="margin-bottom:10px;">-->
                                <!--    <div style="font-weight:600; font-size:16px; color:#333;">-->
                                <!--        Bill 2: Living Expenses (Car: Loan) - -->
                                <!--        <span style="color:#000; font-weight:700;">$4,000</span>-->
                                <!--    </div>-->
                                <!--    <div style="font-size:14px; color:#6c6c6c; margin-left:10px;">-->
                                <!--        --- Coverage Period: 6 months-->
                                <!--    </div>-->
                                <!--</div>-->
                                
                                <?php
                                    // EverGrace business rule (per Mark): Goal = exact sum of bills. Always.
                                    // So in a healthy row, sum(bills) ÷ goal = ~1.0. Anything else means storage
                                    // is broken. The known bug: at some point the wizard started storing
                                    // amount_cents 100x too large, making sum(bills) ÷ goal = ~100.
                                    //
                                    // Detection: if the ratio of bill-sum to goal is > 50, that's overwhelmingly
                                    // the 100x bug (no realistic data scenario produces a 50x-100x gap otherwise).
                                    // Divide every bill by 100 for display.
                                    $bills = [];
                                    while ($bill = mysqli_fetch_assoc($sqlResult)) { $bills[] = $bill; }

                                    $goalForCap = isset($row['target_amount']) ? (float)$row['target_amount'] : 0;
                                    $sumDollars = 0;
                                    foreach ($bills as $b) {
                                        $sumDollars += (isset($b['amount_cents']) ? (float)$b['amount_cents'] : 0) / 100;
                                    }
                                    $correctionFactor = ($goalForCap > 0 && $sumDollars > $goalForCap * 50) ? 100 : 1;

                                    foreach ($bills as $bill) {
                                        $amountCents = isset($bill['amount_cents']) ? (float)$bill['amount_cents'] : 0;
                                        $amount = ($amountCents / 100) / $correctionFactor;
                                        // Show cents so $455.55 doesn't display as $455
                                        $formattedAmount = number_format($amount, 2);

                                        $cleanBillLabel = isset($bill['bill_label']) ? trim($bill['bill_label']) : '';
                                        $cleanBillLabel = preg_replace('/\s*\(\$?[0-9,]+(?:\.[0-9]{1,2})?\)\s*$/', '', $cleanBillLabel);

                                        echo '
                                            <div style="margin-bottom:10px;">
                                                <div style="font-weight:600; font-size:16px; color:#333;">
                                                    Bill '.$counter.': '.htmlspecialchars($cleanBillLabel).' -
                                                    <span style="color:#000; font-weight:700;">$'.$formattedAmount.'</span>
                                                </div>';

                                        if ($row['what_best_desc_type'] == 'living') {
                                            echo '
                                                <div style="font-size:14px; color:#6c6c6c; margin-left:10px;">
                                                    Coverage Period: 2 months
                                                </div>
                                            ';
                                        }

                                        echo '
                                            </div>
                                        ';

                                        $counter++;
                                    }
                                ?>
                                
                            </div>    
                            
                            <div class="col-12 ">
                            <!--<div class="col-xxl-12 col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">-->
                                <div class="fund_raisers_grid_item_prograssbar_wrapper  mt-2">
                                       <?php 
                                            $Q_pay="SELECT SUM(`donated_amount`) as `total_donation` FROM `donations` WHERE `fundraiser_id`='".$_GET['id']."'";
                                            $pay_run=mysqli_query($conn,$Q_pay);
                                            $row_pay=mysqli_fetch_assoc($pay_run);
                                                $row_pay['total_donation'];
                                                $prograss=0;
                                                $remaining=$rows['target_amount'];
                                                if($row_pay['total_donation']>=$rows['target_amount']){
                                                    $prograss=100;
                                                }else{
                                                  $remaining = ($rows['target_amount']-$row_pay['total_donation']);
                                                  $prograss = floor((($row_pay['total_donation']/$rows['target_amount'])*100));
                                                }
                                            
                                            
                                            ?>
                                    <div class="progress fund_raisers_grid_item_prograssbar_outer">
                                        <div class="progress-bar fund_raisers_grid_item_prograssbar_inner " role="progressbar" style="width: <?php echo $prograss; ?>%" aria-valuenow="<?php echo $prograss; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-6">
                                            <span class="fund_raisers_grid_item_goal">Goal: $<?php echo number_format($rows['target_amount']); ?></span>
                                        </div>
                                        <div class="col-6 text-end">
                                         <?php if($prograss==100){
                                         ?>
                                         <span class="fund_raisers_grid_item_remaining">Completed</span>
                                         
                                         <?php
                                         }else{
                                         ?>
                                         <span class="fund_raisers_grid_item_remaining">Remaining: $<?php echo number_format($remaining); ?></span>
                                         <?php
                                         } ?>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="dash mb-3 mt-3"></div>
                        <div class="row">
                            <div class=" col-12">
                                <span class="verified_fundriaser_bnt1">
                                    <svg width="20" height="19" viewBox="0 0 20 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path id="Vector" d="M6.63276 18.3274L4.97457 15.5346L1.83274 14.8364L2.13819 11.6073L0 9.16368L2.13819 6.72004L1.83274 3.49093L4.97457 2.79274L6.63276 0L9.60005 1.26546L12.5673 0L14.2255 2.79274L17.3674 3.49093L17.0619 6.72004L19.2001 9.16368L17.0619 11.6073L17.3674 14.8364L14.2255 15.5346L12.5673 18.3274L9.60005 17.0619L6.63276 18.3274ZM8.68368 12.2619L13.6146 7.33095L12.3928 6.06549L8.68368 9.7746L6.80731 7.94186L5.58548 9.16368L8.68368 12.2619Z" fill="#19EC60" />
                                    </svg>

                                    <span class="verified_span">Verified Fundraiser </span>
                                </span>

                                <span class="GabbyJohnson_btn ">
                            </div>
                            <div class="col-xxl-6 col-xl-8 col-lg-8 col-md-8 col-sm-8 col-12 Gabby_Johnson_is ">

                                <!--<svg class="Gabby_Johnson_is_svg" style="margin-right: 20px;" width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                <!--    <g id="avatar">-->
                                <!--        <path id="Vector" fill-rule="evenodd" clip-rule="evenodd" d="M15.6741 10.01C14.7722 10.979 13.5229 11.5508 12.2001 11.6C10.8773 11.5505 9.62809 10.9784 8.72641 10.0093C7.82473 9.04012 7.34417 7.75295 7.39011 6.43C7.34146 5.10536 7.82081 3.8156 8.72277 2.84426C9.62473 1.87292 10.8755 1.29948 12.2001 1.25C13.5247 1.29948 14.7755 1.87292 15.6774 2.84426C16.5794 3.8156 17.0588 5.10536 17.0101 6.43C17.0563 7.75315 16.5759 9.04061 15.6741 10.01ZM14.6111 3.91C13.9914 3.22107 13.1251 2.80426 12.2001 2.75C11.2751 2.80425 10.4088 3.22106 9.78909 3.90999C9.16942 4.59893 8.8464 5.50442 8.89011 6.43C8.84647 7.35457 9.1698 8.25895 9.78972 8.94629C10.4096 9.63363 11.276 10.0483 12.2001 10.1C13.1243 10.0483 13.9906 9.63363 14.6105 8.94629C15.2304 8.25895 15.5537 7.35457 15.5101 6.43C15.5535 5.50428 15.2301 4.59877 14.6101 3.91H14.6111ZM15.4001 12.42C19.9601 13.58 21.4301 17.39 22.3401 21.33C22.3669 21.4286 22.3733 21.5316 22.3589 21.6328C22.3444 21.7339 22.3094 21.831 22.256 21.9181C22.2026 22.0052 22.132 22.0805 22.0484 22.1393C21.9648 22.1981 21.8701 22.2392 21.7701 22.26H21.6001C21.4313 22.2581 21.2679 22.2001 21.1357 22.0951C21.0035 21.9901 20.9101 21.844 20.8701 21.68C19.9601 17.71 18.7201 15 15.4601 14C15.0399 14.442 14.5343 14.7939 13.9738 15.0344C13.4134 15.2749 12.8099 15.3989 12.2001 15.3989C11.5903 15.3989 10.9868 15.2749 10.4264 15.0344C9.86595 14.7939 9.36028 14.442 8.94011 14C5.68011 15 4.44011 17.7 3.53011 21.67C3.50048 21.7894 3.44233 21.8998 3.36063 21.9918C3.27893 22.0837 3.17613 22.1545 3.06106 22.1979C2.94599 22.2414 2.82209 22.2563 2.7 22.2413C2.5779 22.2264 2.46127 22.182 2.36011 22.112C2.23799 22.0263 2.14422 21.9061 2.09078 21.7668C2.03734 21.6275 2.02666 21.4754 2.06011 21.33C3.00011 17.42 4.44011 13.58 9.00011 12.42C9.13492 12.3828 9.27764 12.3858 9.41083 12.4284C9.54401 12.471 9.66191 12.5515 9.75011 12.66C10.0431 13.0288 10.4156 13.3268 10.8398 13.5315C11.2641 13.7363 11.729 13.8427 12.2001 13.8427C12.6712 13.8427 13.1361 13.7363 13.5604 13.5315C13.9846 13.3268 14.3571 13.0288 14.6501 12.66C14.7383 12.5515 14.8562 12.471 14.9894 12.4284C15.1226 12.3858 15.2653 12.3828 15.4001 12.42Z" fill="#252525" />-->
                                <!--    </g>-->
                                <!--</svg>-->


                                <!--<span class="fundraiserGabby">-->
                                   <?php
                                // <!--    $SQL="SELECT * FROM Users where id='".$rows['user_id']."'";-->
                                // <!--    $resql=mysqli_query($conn,$SQL);-->
                                // <!--    $user=mysqli_fetch_assoc($resql);-->
                                // <!--    echo $user['fname']." ".$user['lname'];-->
                                    ?>
                                <!--    is organizing this fundraiser.</span>-->
                            </div>
                        </div>

                    </div>
                    <div class="dash mb-3 mt-3"></div>
                    
                    <p class="fundraiser_profile_para"> <?php echo $rows['story'] ?></p>
                    <!--<div class="see_more_btn d-flex  justify-content-right">-->
                    <!--    <a href="#">Read More...</a>-->
                    <!--</div>-->
                    <?php
                        $status_updates_query="SELECT * FROM `fund_raise_application_updates` WHERE `application_id`='".$_GET['id']."'";
                        $status_updates=mysqli_query($conn,$status_updates_query);
                        $status_rows_count = mysqli_num_rows($status_updates);
                        if($status_rows_count > 0){
                            echo "<h3>Updates ($status_rows_count):</h3>";
                            while($status_update=mysqli_fetch_assoc($status_updates)){
                        ?>
                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g id="avatar">
                                        <path id="Vector" fill-rule="evenodd" clip-rule="evenodd" d="M15.4739 10.8C14.572 11.769 13.3227 12.3408 11.9999 12.39C10.6771 12.3405 9.42789 11.7685 8.52621 10.7993C7.62454 9.83016 7.14398 8.54299 7.18991 7.22004C7.14127 5.8954 7.62061 4.60564 8.52258 3.6343C9.42454 2.66295 10.6753 2.08952 11.9999 2.04004C13.3245 2.08952 14.5753 2.66295 15.4772 3.6343C16.3792 4.60564 16.8586 5.8954 16.8099 7.22004C16.8561 8.54319 16.3757 9.83065 15.4739 10.8ZM14.4109 4.70004C13.7913 4.01111 12.9249 3.5943 11.9999 3.54004C11.0749 3.59429 10.2086 4.0111 9.58889 4.70003C8.96922 5.38897 8.6462 6.29445 8.68991 7.22004C8.64627 8.14461 8.9696 9.04899 9.58952 9.73633C10.2094 10.4237 11.0758 10.8383 11.9999 10.89C12.9241 10.8383 13.7904 10.4237 14.4103 9.73633C15.0302 9.04899 15.3536 8.14461 15.3099 7.22004C15.3533 6.29432 15.0299 5.38881 14.4099 4.70004H14.4109ZM15.1999 13.21C19.7599 14.37 21.2299 18.18 22.1399 22.12C22.1667 22.2186 22.1731 22.3217 22.1587 22.4228C22.1442 22.5239 22.1092 22.6211 22.0558 22.7082C22.0024 22.7953 21.9318 22.8705 21.8482 22.9293C21.7646 22.9881 21.6699 23.0292 21.5699 23.05H21.3999C21.2311 23.0482 21.0677 22.9902 20.9355 22.8851C20.8033 22.7801 20.7099 22.6341 20.6699 22.47C19.7599 18.5 18.5199 15.79 15.2599 14.79C14.8397 15.232 14.3341 15.584 13.7736 15.8244C13.2132 16.0649 12.6098 16.1889 11.9999 16.1889C11.3901 16.1889 10.7866 16.0649 10.2262 15.8244C9.66576 15.584 9.16009 15.232 8.73991 14.79C5.47991 15.79 4.23991 18.49 3.32991 22.46C3.30029 22.5794 3.24213 22.6898 3.16043 22.7818C3.07873 22.8737 2.97593 22.9445 2.86086 22.988C2.74579 23.0314 2.62189 23.0463 2.4998 23.0314C2.37771 23.0164 2.26107 22.972 2.15991 22.902C2.0378 22.8163 1.94402 22.6961 1.89058 22.5568C1.83714 22.4175 1.82646 22.2654 1.85991 22.12C2.79991 18.21 4.23991 14.37 8.79991 13.21C8.93473 13.1729 9.07744 13.1758 9.21063 13.2184C9.34382 13.261 9.46171 13.3415 9.54991 13.45C9.84292 13.8189 10.2154 14.1168 10.6397 14.3216C11.0639 14.5264 11.5289 14.6327 11.9999 14.6327C12.471 14.6327 12.936 14.5264 13.3602 14.3216C13.7844 14.1168 14.1569 13.8189 14.4499 13.45C14.5381 13.3415 14.656 13.261 14.7892 13.2184C14.9224 13.1758 15.0651 13.1729 15.1999 13.21Z" fill="#252525" />
                                    </g>
                                </svg>
                                <span class="Gabby_Johnson"><?php echo $status_update["user_id"] == $user["id"] ? $user['fname']." ".$user['lname'] : 'Evergrace' ?></span>
                                <p class="Ashley_para" style="margin-left: 25px;"><?= $status_update["status"] ?></p>
                        <?php 
                            }
                        }
                    ?>
                    <div class="fundraiser_profile_icon pt-3">
                        <?php
                            $SQL="SELECT * FROM `reactions` WHERE `fundraise_id` ='".$_GET['id']."' order by id desc limit 3";
                            $res=mysqli_query($conn,$SQL);
                            while($emojies=mysqli_fetch_assoc($res)){
                                ?>
                                
                                <img src="<?php echo $emojies['emoji']; ?>" style="width:30px;height:30px;">
                                <?php
                            }
                        
                        ?>
                               
                            <?php
                            $SQL="SELECT count(*) as total_reactions FROM `reactions` WHERE `fundraise_id` ='".$_GET['id']."'";
                            $res=mysqli_query($conn,$SQL);
                           $emojies=mysqli_fetch_assoc($res);
                              if($emojies['total_reactions']>3){
                                  ?>
                                       <span><?php echo $emojies['total_reactions']; ?>+</span>
                                  <?php
                              }
                         
                        
                        ?>
                   
                    </div>
                    <div class="show_yor_support pt-4">
                        <?php
                        if(isset($_SESSION['user'])){
                            $SQL="SELECT * FROM `reactions` WHERE `fundraise_id` ='".$_GET['id']."' and `user_id`='".$_SESSION['user']['id']."' order by id desc limit 1";
                            $res=mysqli_query($conn,$SQL);
                            $rrrrr=mysqli_fetch_assoc($res);
                            if(mysqli_num_rows($res)>0){
                                ?>
                                  <img src="<?php echo $rrrrr['emoji']; ?>" id="react_button" style="width:40px;height:40px;border:1px solid black; padding:5px; border-radius:50px">
                                <?php
                            }else{
                                ?>
                                    <svg class="show_yor_support_text_mobile" id="react_button" width="48" height="48" viewBox="0 0 48 48"  fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.5" y="0.5" width="47" height="47" rx="23.5" stroke="#C0BDB8" />
                                        <path d="M33.4403 17.26C32.0903 15.7 30.2603 14.99 28.3903 15.28C26.6203 15.57 25.0803 16.71 24.0003 18.47C22.9203 16.71 21.3703 15.57 19.6103 15.28C17.7603 14.97 15.9103 15.7 14.5603 17.26C13.4603 18.53 13.0303 20.22 13.3503 22.03C13.8103 24.63 15.9603 28.63 23.6303 32.91C23.7403 32.97 23.8703 33.01 24.0003 33.01C24.1303 33.01 24.2503 32.98 24.3703 32.91C25.0003 32.56 25.6003 32.2 26.1603 31.85C26.2436 31.7981 26.316 31.7303 26.3732 31.6505C26.4304 31.5706 26.4713 31.4803 26.4936 31.3847C26.5159 31.289 26.5191 31.1899 26.5031 31.093C26.4871 30.9962 26.4521 30.9034 26.4003 30.82C26.3484 30.7366 26.2806 30.6642 26.2008 30.607C26.1209 30.5498 26.0306 30.5089 25.935 30.4867C25.8393 30.4644 25.7402 30.4611 25.6433 30.4772C25.5464 30.4932 25.4536 30.5281 25.3703 30.58C24.9403 30.85 24.4803 31.12 24.0103 31.39C16.7803 27.28 15.1503 23.61 14.8303 21.77C14.5903 20.4 14.8903 19.18 15.7003 18.24C16.7103 17.07 18.0203 16.54 19.3703 16.76C21.0303 17.03 22.4703 18.36 23.3103 20.41C23.5403 20.97 24.4703 20.97 24.7003 20.41C25.5403 18.36 26.9803 17.03 28.6403 16.76C29.9903 16.54 31.2903 17.06 32.3103 18.24C33.5403 19.67 33.5703 21.74 32.3903 23.93C32.1903 24.29 32.3303 24.75 32.6903 24.95C33.0603 25.15 33.5103 25.01 33.7103 24.65C35.1803 21.92 35.0803 19.16 33.4403 17.26Z" fill="#252525" />
                                        <path d="M32.9297 27.4H30.6797V25.15C30.6797 24.74 30.3397 24.4 29.9297 24.4C29.5197 24.4 29.1797 24.74 29.1797 25.15V27.4H26.9297C26.5197 27.4 26.1797 27.74 26.1797 28.15C26.1797 28.56 26.5197 28.9 26.9297 28.9H29.1797V31.15C29.1797 31.56 29.5197 31.9 29.9297 31.9C30.3397 31.9 30.6797 31.56 30.6797 31.15V28.9H32.9297C33.3397 28.9 33.6797 28.56 33.6797 28.15C33.6797 27.74 33.3397 27.4 32.9297 27.4Z" fill="#252525" />
                                    </svg>
                                <?php
                            }
                        }else{
                                ?>
                                    <svg class="show_yor_support_text_mobile" id="react_button" width="48" height="48" viewBox="0 0 48 48"  fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.5" y="0.5" width="47" height="47" rx="23.5" stroke="#C0BDB8" />
                                        <path d="M33.4403 17.26C32.0903 15.7 30.2603 14.99 28.3903 15.28C26.6203 15.57 25.0803 16.71 24.0003 18.47C22.9203 16.71 21.3703 15.57 19.6103 15.28C17.7603 14.97 15.9103 15.7 14.5603 17.26C13.4603 18.53 13.0303 20.22 13.3503 22.03C13.8103 24.63 15.9603 28.63 23.6303 32.91C23.7403 32.97 23.8703 33.01 24.0003 33.01C24.1303 33.01 24.2503 32.98 24.3703 32.91C25.0003 32.56 25.6003 32.2 26.1603 31.85C26.2436 31.7981 26.316 31.7303 26.3732 31.6505C26.4304 31.5706 26.4713 31.4803 26.4936 31.3847C26.5159 31.289 26.5191 31.1899 26.5031 31.093C26.4871 30.9962 26.4521 30.9034 26.4003 30.82C26.3484 30.7366 26.2806 30.6642 26.2008 30.607C26.1209 30.5498 26.0306 30.5089 25.935 30.4867C25.8393 30.4644 25.7402 30.4611 25.6433 30.4772C25.5464 30.4932 25.4536 30.5281 25.3703 30.58C24.9403 30.85 24.4803 31.12 24.0103 31.39C16.7803 27.28 15.1503 23.61 14.8303 21.77C14.5903 20.4 14.8903 19.18 15.7003 18.24C16.7103 17.07 18.0203 16.54 19.3703 16.76C21.0303 17.03 22.4703 18.36 23.3103 20.41C23.5403 20.97 24.4703 20.97 24.7003 20.41C25.5403 18.36 26.9803 17.03 28.6403 16.76C29.9903 16.54 31.2903 17.06 32.3103 18.24C33.5403 19.67 33.5703 21.74 32.3903 23.93C32.1903 24.29 32.3303 24.75 32.6903 24.95C33.0603 25.15 33.5103 25.01 33.7103 24.65C35.1803 21.92 35.0803 19.16 33.4403 17.26Z" fill="#252525" />
                                        <path d="M32.9297 27.4H30.6797V25.15C30.6797 24.74 30.3397 24.4 29.9297 24.4C29.5197 24.4 29.1797 24.74 29.1797 25.15V27.4H26.9297C26.5197 27.4 26.1797 27.74 26.1797 28.15C26.1797 28.56 26.5197 28.9 26.9297 28.9H29.1797V31.15C29.1797 31.56 29.5197 31.9 29.9297 31.9C30.3397 31.9 30.6797 31.56 30.6797 31.15V28.9H32.9297C33.3397 28.9 33.6797 28.56 33.6797 28.15C33.6797 27.74 33.3397 27.4 32.9297 27.4Z" fill="#252525" />
                                    </svg>
                                <?php
                        }
                        
                        ?>
                    
                        <span class="show_yor_support_text">Show your support for this Fundraiser</span>
                    </div>
                    <div class=" pt-4">
                               <?php 
                            
                            if($prograss>=100){
                                 ?>
                                    <a class="donate-share-btn" disabled>Donate</a>
                                  <!--<a  style="opacity:0.8;cursor:no-drop;">Donate</a>-->
                                <?php
                            }else{
                                ?>
                                  <a class="donate-share-btn" href="donate.php?id=<?php echo $_GET['id']; ?>">Donate</a>
               
                                <?php
                            }
                            ?>
                 
                        
                        <a href="#" data-bs-toggle="modal" class="donate-share-btn" data-bs-target="#sharemodal">Share</a>
                    </div>
                    <div class="dash mb-3 mt-3 pt-2"></div>

                    <div class="fundriaser_organizer">
                        <h3 class="fundriaser_organizer_h3">Organizer</h3>

                        <?php 
                            $SQL="SELECT * FROM Users where id='".$rows['user_id']."'";
                            $resql=mysqli_query($conn,$SQL);
                            $user=mysqli_fetch_assoc($resql);  
                            
                            $path = "user/Images/"; 
    
                            $img = (!empty($user['image']) && file_exists("user/Images/" . $user['image'])) 
                                   ? $path . $user['image'] 
                                   : $path . "profile.png";
                        ?>
                    
                        <img src="<?php echo $img; ?>" 
                            style="height:40px; width:40px; border-radius:50%; object-fit:cover;" 
                            alt="User Image">
                        <!--<svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                        <!--    <g id="avatar">-->
                        <!--        <path id="Vector" fill-rule="evenodd" clip-rule="evenodd" d="M15.4739 10.8C14.572 11.769 13.3227 12.3408 11.9999 12.39C10.6771 12.3405 9.42789 11.7685 8.52621 10.7993C7.62454 9.83016 7.14398 8.54299 7.18991 7.22004C7.14127 5.8954 7.62061 4.60564 8.52258 3.6343C9.42454 2.66295 10.6753 2.08952 11.9999 2.04004C13.3245 2.08952 14.5753 2.66295 15.4772 3.6343C16.3792 4.60564 16.8586 5.8954 16.8099 7.22004C16.8561 8.54319 16.3757 9.83065 15.4739 10.8ZM14.4109 4.70004C13.7913 4.01111 12.9249 3.5943 11.9999 3.54004C11.0749 3.59429 10.2086 4.0111 9.58889 4.70003C8.96922 5.38897 8.6462 6.29445 8.68991 7.22004C8.64627 8.14461 8.9696 9.04899 9.58952 9.73633C10.2094 10.4237 11.0758 10.8383 11.9999 10.89C12.9241 10.8383 13.7904 10.4237 14.4103 9.73633C15.0302 9.04899 15.3536 8.14461 15.3099 7.22004C15.3533 6.29432 15.0299 5.38881 14.4099 4.70004H14.4109ZM15.1999 13.21C19.7599 14.37 21.2299 18.18 22.1399 22.12C22.1667 22.2186 22.1731 22.3217 22.1587 22.4228C22.1442 22.5239 22.1092 22.6211 22.0558 22.7082C22.0024 22.7953 21.9318 22.8705 21.8482 22.9293C21.7646 22.9881 21.6699 23.0292 21.5699 23.05H21.3999C21.2311 23.0482 21.0677 22.9902 20.9355 22.8851C20.8033 22.7801 20.7099 22.6341 20.6699 22.47C19.7599 18.5 18.5199 15.79 15.2599 14.79C14.8397 15.232 14.3341 15.584 13.7736 15.8244C13.2132 16.0649 12.6098 16.1889 11.9999 16.1889C11.3901 16.1889 10.7866 16.0649 10.2262 15.8244C9.66576 15.584 9.16009 15.232 8.73991 14.79C5.47991 15.79 4.23991 18.49 3.32991 22.46C3.30029 22.5794 3.24213 22.6898 3.16043 22.7818C3.07873 22.8737 2.97593 22.9445 2.86086 22.988C2.74579 23.0314 2.62189 23.0463 2.4998 23.0314C2.37771 23.0164 2.26107 22.972 2.15991 22.902C2.0378 22.8163 1.94402 22.6961 1.89058 22.5568C1.83714 22.4175 1.82646 22.2654 1.85991 22.12C2.79991 18.21 4.23991 14.37 8.79991 13.21C8.93473 13.1729 9.07744 13.1758 9.21063 13.2184C9.34382 13.261 9.46171 13.3415 9.54991 13.45C9.84292 13.8189 10.2154 14.1168 10.6397 14.3216C11.0639 14.5264 11.5289 14.6327 11.9999 14.6327C12.471 14.6327 12.936 14.5264 13.3602 14.3216C13.7844 14.1168 14.1569 13.8189 14.4499 13.45C14.5381 13.3415 14.656 13.261 14.7892 13.2184C14.9224 13.1758 15.0651 13.1729 15.1999 13.21Z" fill="#252525" />-->
                        <!--    </g>-->
                        <!--</svg>-->
                        <span class="Gabby_Johnson"> <?php
                            echo $user['fname']." ".$user['lname']; ?>
                        </span>
                        <p class="Organizer_p " style="margin-left: 25px;"> Organizer <br><?php echo  $user['country']; ?></p>
                        <!--<div class="Contact_support_btn pt-2">-->
                        <div class="pt-2">
                            <a class="donate-share-btn" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Contact</a>
                            <div class="dash mb-3 mt-3 pt-2"></div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-xxl-8">
                            <div class="word_0f_suppor">
                                <?php
                                 $Q_pay_count_data="SELECT count(*) as `total_donation` FROM `donations` WHERE `fundraiser_id`='".$_GET['id']."'";
                                            $pay_coumt_data_run=mysqli_query($conn,$Q_pay_count_data);
                                           $row_pay_count_data=mysqli_fetch_assoc($pay_coumt_data_run);
                                           
                                       
                                ?>
                                <h3 class="fundriaser_organizer_h3 pb-3">Words of support (<?php echo $row_pay_count_data['total_donation']; ?>)</h3>
                                <span class="please_donate ">Please donate to share words of support.</span>
                            </div>
                            <div class="word_support_info pt-5">

                             <?php
                             if(isset($_GET['support']) && $_GET['support']=='all'){
                                   $Q_pay_data="SELECT * FROM `donations` WHERE `fundraiser_id`='".$_GET['id']."'";
                             }else{
                                   $Q_pay_data="SELECT * FROM `donations` WHERE `fundraiser_id`='".$_GET['id']."' limit 3";
                             }
                                 
                                            $pay_data_run=mysqli_query($conn,$Q_pay_data);
                                          while($row_pay_data=mysqli_fetch_assoc($pay_data_run)){
                                              ?>
                                               <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g id="avatar">
                                                        <path id="Vector" fill-rule="evenodd" clip-rule="evenodd" d="M15.4739 10.8C14.572 11.769 13.3227 12.3408 11.9999 12.39C10.6771 12.3405 9.42789 11.7685 8.52621 10.7993C7.62454 9.83016 7.14398 8.54299 7.18991 7.22004C7.14127 5.8954 7.62061 4.60564 8.52258 3.6343C9.42454 2.66295 10.6753 2.08952 11.9999 2.04004C13.3245 2.08952 14.5753 2.66295 15.4772 3.6343C16.3792 4.60564 16.8586 5.8954 16.8099 7.22004C16.8561 8.54319 16.3757 9.83065 15.4739 10.8ZM14.4109 4.70004C13.7913 4.01111 12.9249 3.5943 11.9999 3.54004C11.0749 3.59429 10.2086 4.0111 9.58889 4.70003C8.96922 5.38897 8.6462 6.29445 8.68991 7.22004C8.64627 8.14461 8.9696 9.04899 9.58952 9.73633C10.2094 10.4237 11.0758 10.8383 11.9999 10.89C12.9241 10.8383 13.7904 10.4237 14.4103 9.73633C15.0302 9.04899 15.3536 8.14461 15.3099 7.22004C15.3533 6.29432 15.0299 5.38881 14.4099 4.70004H14.4109ZM15.1999 13.21C19.7599 14.37 21.2299 18.18 22.1399 22.12C22.1667 22.2186 22.1731 22.3217 22.1587 22.4228C22.1442 22.5239 22.1092 22.6211 22.0558 22.7082C22.0024 22.7953 21.9318 22.8705 21.8482 22.9293C21.7646 22.9881 21.6699 23.0292 21.5699 23.05H21.3999C21.2311 23.0482 21.0677 22.9902 20.9355 22.8851C20.8033 22.7801 20.7099 22.6341 20.6699 22.47C19.7599 18.5 18.5199 15.79 15.2599 14.79C14.8397 15.232 14.3341 15.584 13.7736 15.8244C13.2132 16.0649 12.6098 16.1889 11.9999 16.1889C11.3901 16.1889 10.7866 16.0649 10.2262 15.8244C9.66576 15.584 9.16009 15.232 8.73991 14.79C5.47991 15.79 4.23991 18.49 3.32991 22.46C3.30029 22.5794 3.24213 22.6898 3.16043 22.7818C3.07873 22.8737 2.97593 22.9445 2.86086 22.988C2.74579 23.0314 2.62189 23.0463 2.4998 23.0314C2.37771 23.0164 2.26107 22.972 2.15991 22.902C2.0378 22.8163 1.94402 22.6961 1.89058 22.5568C1.83714 22.4175 1.82646 22.2654 1.85991 22.12C2.79991 18.21 4.23991 14.37 8.79991 13.21C8.93473 13.1729 9.07744 13.1758 9.21063 13.2184C9.34382 13.261 9.46171 13.3415 9.54991 13.45C9.84292 13.8189 10.2154 14.1168 10.6397 14.3216C11.0639 14.5264 11.5289 14.6327 11.9999 14.6327C12.471 14.6327 12.936 14.5264 13.3602 14.3216C13.7844 14.1168 14.1569 13.8189 14.4499 13.45C14.5381 13.3415 14.656 13.261 14.7892 13.2184C14.9224 13.1758 15.0651 13.1729 15.1999 13.21Z" fill="#252525" />
                                                    </g>
                                                </svg>
                                                <span class="Gabby_Johnson"><?php if($row_pay_data['dont_display_name']=='No'){ echo ' Anonymous'; }else{ echo $row_pay_data['name']; } ?></span>
                                                <p class="Ashley_para" style="margin-left: 25px;"> $<?php echo number_format($row_pay_data['ammount']) ?> · <?php
                                                // Assuming $rows['createDate'] is in a valid date format (e.g., 'Y-m-d H:i:s')
                                                $createDate = $row_pay_data['createDate'];
                                                
                                                // Get the current date
                                                $currentDate = new DateTime();
                                                
                                                // Create a DateTime object from the createDate
                                                $createdDate = new DateTime($createDate);
                                                
                                                // Calculate the difference between the two dates
                                                $interval = $currentDate->diff($createdDate);
                                                
                                                // Get the difference in days
                                                $daysDifference = $interval->days;
                                                
                                                // Display the result
                                                if($daysDifference==0){
                                                    echo 'today';
                                                }else{
                                                    echo $daysDifference . " d";
                                                } ?>  <br><?php echo $row_pay_data['remarks']; ?></p>
                                              <?php 
                                          }
                             ?>
                       

                            </div>
                            <?php
                            $DDD="SELECT * FROM `donations` WHERE `fundraiser_id`='".$_GET['id']."'";
                            $ss=mysqli_query($conn,$DDD);
                            
                            if(mysqli_num_rows($ss)>3){
                                if(isset($_GET['support'])){
                                    
                                }else{
                                     ?>
                                
                                 <div class="see_more_btn d-flex  justify-content-center">
                                <a href="?id=<?php echo $_GET['id']; ?>&support=all">Read More...</a>
                            </div>
                                <?php
                                }
                               
                            }
                            
                            ?>
                           
                            <div class="dash mb-3 mt-3 pt-2"></div>
                            <spa class="create_7d">Created <?php
// Assuming $rows['createDate'] is in a valid date format (e.g., 'Y-m-d H:i:s')
$createDate = $rows['createDate'];

// Get the current date
$currentDate = new DateTime();

// Create a DateTime object from the createDate
$createdDate = new DateTime($createDate);

// Calculate the difference between the two dates
$interval = $currentDate->diff($createdDate);

// Get the difference in days
$daysDifference = $interval->days;

// Display the result
echo $daysDifference . " days ago";
?>
</span>
                                <span class="medical_para" style="text-decoration: underline;"><?php echo $rows['what_best_desc']; ?></span>
                                <div class="dash mb-3 mt-3 pt-2"></div>

                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g id="flag">
                                        <path id="Vector" d="M21.41 4.46984C21.3059 4.40175 21.1865 4.36061 21.0626 4.35014C20.9386 4.33966 20.814 4.36018 20.7 4.40984C17.25 5.91984 15.12 5.02984 12.86 4.09984C10.33 3.03984 7.7 1.94984 3.6 4.55984C3.49345 4.62701 3.40554 4.71994 3.34437 4.83004C3.2832 4.94015 3.25075 5.06388 3.25 5.18984V23.1898C3.25 23.3887 3.32902 23.5795 3.46967 23.7202C3.61032 23.8608 3.80109 23.9398 4 23.9398C4.19891 23.9398 4.38968 23.8608 4.53033 23.7202C4.67098 23.5795 4.75 23.3887 4.75 23.1898V5.60984C8 3.69984 10 4.52984 12.29 5.47984C14.41 6.36984 16.79 7.35984 20.29 6.18984V13.5998C17.22 14.7898 15.23 13.9598 13.29 13.1698C11.35 12.3798 9.22 11.4798 6.42 13.1698C6.24894 13.2719 6.12544 13.4378 6.07668 13.631C6.02792 13.8242 6.05789 14.0288 6.16 14.1998C6.26211 14.3709 6.42799 14.4944 6.62115 14.5432C6.81431 14.5919 7.01894 14.5619 7.19 14.4598C9.34 13.1698 10.83 13.7798 12.72 14.5598C14.81 15.4298 17.42 16.5598 21.33 14.7898C21.4625 14.7319 21.5755 14.6369 21.6553 14.5162C21.7352 14.3956 21.7784 14.2545 21.78 14.1098V5.10984C21.779 4.98027 21.7443 4.85319 21.6795 4.74101C21.6146 4.62883 21.5218 4.5354 21.41 4.46984Z" fill="#807E7D" />
                                    </g>
                                </svg>
                                <span class="report_fundraiser" style="cursor:pointer; color:red;" data-id="<?php echo (int)$_GET['id']; ?>">
                                    Report fundraiser
                                </span>

                                <div class="report_box" style="display:none; margin-top:8px;">
                                    <input type="text" id="reportMessage" placeholder="Enter your message...">
                                    <button id="sendReport">Send</button>
                                </div>
                                <style>
                                    #sendReport{
                                        border-radius: 50px;
                                        padding: 10px 25px;
                                        background: #284B63;
                                        font-family: var(--font-family);
                                        font-weight: 600;
                                        font-size: 20px;
                                        text-align: center;
                                        color: #FFF;
                                        text-decoration: none;
                                        margin: 10px 10px;
                                        border: 2px solid #284b63;
                                    }
                                    #reportMessage {
                                        width: 300px;
                                        background: transparent !important;
                                        border: navajowhite;
                                        border-bottom: 1px solid;
                                        border-radius: 0;
                                        padding: 2px 6px;
                                    }
                                </style>
                        </div>
                    </div>

                </div>
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12  " style="position:relative;">

                    <div class="fundraiser_profile_sticky_sidebar fundraiser_sticky_sidebar">
                        <div class="row align-items-center">
                            <div class="col-xxl-8 col-xl-8 col-md-8 col-sm-8 col-8">
                                <div class="fundraiser_goal">
                                    <h1 class="goal_5000">$<?php echo number_format($rows['target_amount']); ?></h1>
                                    <?php
                                        $DDDnn="SELECT SUM(`donated_amount`) as total, count(*) as total_count FROM `donations` WHERE `fundraiser_id`='".$_GET['id']."'";
                                        $ssnn=mysqli_query($conn,$DDDnn);
                                        $total_donation=mysqli_fetch_assoc($ssnn);
                                    ?>
                            
                                    <p class="goal_p">$<?php echo number_format($total_donation['total'] ?? 0); ?> Raised. <?php echo $total_donation['total_count'] ?? 0; ?> donations</p>
                                </div>

                            </div>
                            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-4 col-4">
                               
<div class="progress-holder">
 <div class="semi-circle" id="semi-circle"></div>
 <div class="left-block" id="left-block"></div>
 <div class="right-block" id="right-block"></div>
  <div class="mask" id="mask"><span>0%</span></div>
</div>

<input type="number" min="0" max="100" id="track" value="<?php echo $prograss; ?>" hidden/>


<style>
    .progress-holder{
  position:relative;
  width:100px;
  height:100px;
  border-radius:50%;
  background:#000;
  overflow:hidden;
}
.semi-circle{
    width: 100%;
    height: 100%;
    background: #219D80;
    border-radius: 50%;
    position:absolute;
    top:0px;
    left:0px;
}
.left-block{
    width: 50%;
    height: 100%;
    position: absolute;
    top: 0px;
    left: 0px;
    background: #F4F2EC;
    border-top-left-radius: 50%;
    border-bottom-left-radius: 50%;
}
.right-block{
    width: 50%;
    height: 100%;
    position: absolute;
    top: 0px;
    left: 50%;
    background: #ccc;
    border-top-right-radius:50%;
    border-bottom-right-radius:50%;
    transform-origin: left center;
}
.mask{
    width: 80%;
    height: 80%;
    position: absolute;
    left: 10%;
    top: 10%;
    background: #FFFBF7;
    border-radius: 50%;
    text-align:center;
   }

.mask span{
color: #000;
    font-size: 20px;
    font-family: Arial;
    position: absolute;
    width: 100%;
    text-align: center;
    top: calc(50% - 16px);
    left: calc(0px);
}

/*input{*/
/*  margin-top:20px;*/
/*}*/

</style>
                            </div>
                        </div>








                        <div class="fundraiser_sidebar_btn pt-4">
                            <?php 
                            
                            if($prograss>=100){
                                 ?>
                                
                                  <a  style="opacity:0.8;cursor:no-drop;">Donate</a>
                                <?php
                            }else{
                                ?>
                                  <a href="donate.php?id=<?php echo $_GET['id']; ?>">Donate</a>
               
                                <?php
                            }
                            ?>
                          
                       
                                 <a href="#" data-bs-toggle="modal" data-bs-target="#sharemodal">Share</a>
                                 <?php
                                 if(isset($_SESSION['user'])){
                                     $Qpray="SELECT * FROM prayers where fundraise_id='".$_GET['id']."' and user_id='".$_SESSION['user']['id']."' order  by id desc limit 1";
                                     $repray=mysqli_query($conn,$Qpray);
                                    if(mysqli_num_rows($repray)>0){
                                        $SQL="SELECT count(*) as total FROM prayers where fundraise_id='".$_GET['id']."'";
                                        $rsss=mysqli_query($conn,$SQL);
                                        $ron=mysqli_fetch_assoc($rsss);
                                        ?>
                                        <!-- <a href="#"  style="background:rgba(0,0,0,0);color:#294C64;"><i class="fa-solid fa-check"></i> <?php echo $ron['total']; ?> Saved</a> -->
                                        <a href="#"  style="background:rgba(0,0,0,0);color:#294C64;"><i class="fa-solid fa-check"></i> Saved</a>
                                        <?php
                                    }else{
                                       ?>
                                       <a href="#" id="prayer_button">Save</a>
                                     <?php
                                    }
                                     
                                 }else{ ?>
                                    <a href="signin.php">Save</a>
                                 <?php }
                                 
                                 ?>
                          
                        </div>
                        <?php 
                        $Recent="SELECT * FROM `donations` WHERE `fundraiser_id`='".$_GET['id']."' order by `id` desc limit 1";
                        $run_Recent=mysqli_query($conn,$Recent);
                        $recent_donation_data=mysqli_fetch_assoc($run_Recent);
                             if(mysqli_num_rows($run_Recent)>0){
                             ?>
                             
                                         <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="donor">
                                <path id="Vector" fill-rule="evenodd" clip-rule="evenodd" d="M12.2863 5.09299C12.1717 5.13952 12.0476 5.15742 11.9246 5.14513C11.8016 5.13284 11.6835 5.09073 11.5804 5.02246C11.4774 4.95419 11.3925 4.86182 11.3333 4.75335C11.274 4.64488 11.2421 4.52359 11.2403 4.4V2.11C11.2525 1.91434 11.3371 1.73023 11.4776 1.59347C11.6181 1.45671 11.8043 1.37705 12.0003 1.37C12.1983 1.37521 12.3866 1.45758 12.5248 1.59954C12.663 1.74151 12.7403 1.93185 12.7403 2.13V4.4C12.7424 4.54762 12.7002 4.69249 12.6193 4.81598C12.5384 4.93948 12.4224 5.03595 12.2863 5.09299ZM21.7893 16.403C22.0483 16.688 22.2363 17.029 22.3403 17.4C22.4018 17.5453 22.4166 17.7062 22.3825 17.8603C22.3485 18.0144 22.2673 18.1541 22.1503 18.26C20.2221 20.0006 18.1882 21.6203 16.0603 23.11C16.0022 23.15 15.938 23.1804 15.8703 23.2C14.3303 23.697 12.7203 23.947 11.1003 23.94C9.00372 24.0304 6.92416 23.5278 5.10027 22.49C5.01904 22.4332 4.94989 22.3609 4.89681 22.2773C4.84373 22.1936 4.80778 22.1002 4.79103 22.0026C4.77429 21.9049 4.77709 21.8049 4.79928 21.7083C4.82146 21.6118 4.86258 21.5206 4.92027 21.44C5.03248 21.288 5.19856 21.1847 5.38449 21.1512C5.57042 21.1178 5.7621 21.1567 5.92027 21.26C7.77027 22.56 12.2003 22.82 15.2703 21.82C17.1515 20.4904 18.9607 19.0617 20.6903 17.54C20.6182 17.4001 20.5023 17.2877 20.3603 17.22C19.8603 17.06 18.7303 17.75 17.7303 18.42C16.0003 19.56 13.8403 20.92 11.4303 20.56C10.6282 20.4463 9.86235 20.1522 9.19026 19.7L9.05027 19.6C8.96241 19.532 8.87891 19.4585 8.80027 19.38C8.71025 19.2898 8.64471 19.1781 8.60983 19.0556C8.57494 18.933 8.57186 18.8035 8.60088 18.6795C8.62991 18.5554 8.69007 18.4407 8.77569 18.3463C8.86132 18.2519 8.96958 18.1809 9.09027 18.14C10.7103 17.57 11.7203 16.86 11.9203 16.14C11.9599 15.9622 11.9599 15.7778 11.9203 15.6C10.1498 16.4966 8.21195 17.0142 6.23027 17.12C3.39027 17.45 2.01027 17.7 1.69027 19.88C1.65362 20.0745 1.54438 20.2479 1.38469 20.3648C1.225 20.4818 1.0268 20.5337 0.830265 20.51C0.634227 20.4804 0.457902 20.3743 0.339844 20.215C0.221786 20.0557 0.171602 19.8562 0.200265 19.66C0.670265 16.48 3.00026 15.96 5.41026 15.66C3.87027 13.71 3.22027 11.99 3.47027 10.54C3.59944 9.91895 3.87446 9.33752 4.27263 8.84372C4.67081 8.34991 5.18071 7.95788 5.76027 7.7C6.26464 7.40074 6.82722 7.21289 7.41021 7.14908C7.9932 7.08526 8.58309 7.14695 9.14027 7.33C10.3221 7.81959 11.3218 8.66552 12.0003 9.75C12.6892 8.65911 13.7037 7.8125 14.9003 7.33C15.4575 7.14759 16.0473 7.08624 16.6302 7.15005C17.2131 7.21386 17.7757 7.40135 18.2803 7.7C18.907 7.9745 19.4514 8.40748 19.8599 8.9563C20.2685 9.50512 20.5271 10.1509 20.6103 10.83C20.7703 12.65 19.5803 14.65 17.9203 16.51C18.327 16.1835 18.7989 15.9476 19.3042 15.8183C19.8095 15.6889 20.3366 15.6691 20.8503 15.76C21.2093 15.898 21.5303 16.119 21.7903 16.404L21.7893 16.403ZM11.0003 18.9C11.2223 18.966 11.4503 19.013 11.6803 19.04C12.1323 19.103 12.5903 19.097 13.0403 19.02C17.0103 15.89 19.2803 12.89 19.1103 11.02C19.0541 10.58 18.8818 10.1628 18.6112 9.81136C18.3406 9.45989 17.9813 9.18676 17.5703 9.02C17.2476 8.82113 16.8859 8.69408 16.5097 8.64749C16.1335 8.6009 15.7517 8.63586 15.3903 8.75C13.7103 9.32 12.7103 11.54 12.7103 11.54C12.6397 11.6603 12.5389 11.7601 12.4178 11.8294C12.2968 11.8987 12.1597 11.9351 12.0203 11.9351C11.8808 11.9351 11.7437 11.8987 11.6227 11.8294C11.5017 11.7601 11.4008 11.6603 11.3303 11.54C11.3203 11.51 10.3103 9.32 8.65026 8.75C8.28881 8.63586 7.90702 8.6009 7.53085 8.64749C7.15468 8.69408 6.79295 8.82113 6.47026 9.02C6.1034 9.1815 5.7794 9.42658 5.52416 9.73565C5.26891 10.0447 5.0895 10.4092 5.00027 10.8C4.74026 11.95 5.52027 13.56 7.15027 15.46C8.78494 15.3166 10.3602 14.7778 11.7403 13.89C11.8913 13.7801 12.0784 13.7314 12.2638 13.7536C12.4493 13.7759 12.6195 13.8675 12.7403 14.01C13.0287 14.3448 13.2336 14.7433 13.3379 15.1727C13.4422 15.6021 13.443 16.0502 13.3403 16.48C13.1465 17.0275 12.8373 17.527 12.4335 17.9446C12.0298 18.3621 11.541 18.688 11.0003 18.9ZM15.5203 6.12C15.6188 6.12046 15.7164 6.10124 15.8075 6.06346C15.8985 6.02568 15.981 5.97011 16.0503 5.9L17.0503 4.9C17.1666 4.75642 17.2258 4.57497 17.2166 4.39043C17.2073 4.20589 17.1303 4.03125 17.0003 3.9C16.8628 3.77701 16.6847 3.70901 16.5003 3.70901C16.3158 3.70901 16.1378 3.77701 16.0003 3.9L15.0003 4.9C14.8773 5.0375 14.8093 5.21551 14.8093 5.4C14.8093 5.58448 14.8773 5.76249 15.0003 5.9C15.068 5.96936 15.1489 6.02453 15.2381 6.0623C15.3274 6.10008 15.4233 6.11969 15.5203 6.12ZM8.18326 6.064C8.09201 6.02632 8.00934 5.97053 7.94027 5.9L7.00027 4.9C6.87728 4.76249 6.80928 4.58448 6.80928 4.4C6.80928 4.21551 6.87728 4.0375 7.00027 3.9C7.13777 3.77701 7.31578 3.70901 7.50027 3.70901C7.68475 3.70901 7.86276 3.77701 8.00027 3.9L9.00027 4.84C9.14072 4.98062 9.21961 5.17124 9.21961 5.36999C9.21961 5.56875 9.14072 5.75937 9.00027 5.9C8.85742 6.03717 8.66826 6.11569 8.47027 6.12C8.3718 6.12088 8.27418 6.10183 8.18326 6.064Z" fill="#252525" />
                            </g>
                        </svg>

                        <span class="Gabby_Johnson"><?php if($recent_donation_data['dont_display_name']=='No'){ echo ' Anonymous'; }else{ echo $recent_donation_data['name']; } ?></span>

                        <p class="r_100 " style="margin-left: 25px;"> $<?php echo number_format($recent_donation_data['ammount']);  ?> <br>
                            <li class="recent_donation recent_donate " style="margin-left: 15px;">Recent donation</li>
                            </h1>
                        </p>
                             <?php
                                 
                             }
                        ?>
            
                              <?php 
                $Recent = "SELECT * FROM `donations` WHERE `fundraiser_id`='" . $_GET['id'] . "' ORDER BY `donated_amount` DESC LIMIT 1";

                        $run_Recent=mysqli_query($conn,$Recent);
                        $recent_donation_data=mysqli_fetch_assoc($run_Recent);
                        if(mysqli_num_rows($run_Recent)>0){
                            ?>
                                  <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="donor">
                                <path id="Vector" fill-rule="evenodd" clip-rule="evenodd" d="M12.2863 5.09299C12.1717 5.13952 12.0476 5.15742 11.9246 5.14513C11.8016 5.13284 11.6835 5.09073 11.5804 5.02246C11.4774 4.95419 11.3925 4.86182 11.3333 4.75335C11.274 4.64488 11.2421 4.52359 11.2403 4.4V2.11C11.2525 1.91434 11.3371 1.73023 11.4776 1.59347C11.6181 1.45671 11.8043 1.37705 12.0003 1.37C12.1983 1.37521 12.3866 1.45758 12.5248 1.59954C12.663 1.74151 12.7403 1.93185 12.7403 2.13V4.4C12.7424 4.54762 12.7002 4.69249 12.6193 4.81598C12.5384 4.93948 12.4224 5.03595 12.2863 5.09299ZM21.7893 16.403C22.0483 16.688 22.2363 17.029 22.3403 17.4C22.4018 17.5453 22.4166 17.7062 22.3825 17.8603C22.3485 18.0144 22.2673 18.1541 22.1503 18.26C20.2221 20.0006 18.1882 21.6203 16.0603 23.11C16.0022 23.15 15.938 23.1804 15.8703 23.2C14.3303 23.697 12.7203 23.947 11.1003 23.94C9.00372 24.0304 6.92416 23.5278 5.10027 22.49C5.01904 22.4332 4.94989 22.3609 4.89681 22.2773C4.84373 22.1936 4.80778 22.1002 4.79103 22.0026C4.77429 21.9049 4.77709 21.8049 4.79928 21.7083C4.82146 21.6118 4.86258 21.5206 4.92027 21.44C5.03248 21.288 5.19856 21.1847 5.38449 21.1512C5.57042 21.1178 5.7621 21.1567 5.92027 21.26C7.77027 22.56 12.2003 22.82 15.2703 21.82C17.1515 20.4904 18.9607 19.0617 20.6903 17.54C20.6182 17.4001 20.5023 17.2877 20.3603 17.22C19.8603 17.06 18.7303 17.75 17.7303 18.42C16.0003 19.56 13.8403 20.92 11.4303 20.56C10.6282 20.4463 9.86235 20.1522 9.19026 19.7L9.05027 19.6C8.96241 19.532 8.87891 19.4585 8.80027 19.38C8.71025 19.2898 8.64471 19.1781 8.60983 19.0556C8.57494 18.933 8.57186 18.8035 8.60088 18.6795C8.62991 18.5554 8.69007 18.4407 8.77569 18.3463C8.86132 18.2519 8.96958 18.1809 9.09027 18.14C10.7103 17.57 11.7203 16.86 11.9203 16.14C11.9599 15.9622 11.9599 15.7778 11.9203 15.6C10.1498 16.4966 8.21195 17.0142 6.23027 17.12C3.39027 17.45 2.01027 17.7 1.69027 19.88C1.65362 20.0745 1.54438 20.2479 1.38469 20.3648C1.225 20.4818 1.0268 20.5337 0.830265 20.51C0.634227 20.4804 0.457902 20.3743 0.339844 20.215C0.221786 20.0557 0.171602 19.8562 0.200265 19.66C0.670265 16.48 3.00026 15.96 5.41026 15.66C3.87027 13.71 3.22027 11.99 3.47027 10.54C3.59944 9.91895 3.87446 9.33752 4.27263 8.84372C4.67081 8.34991 5.18071 7.95788 5.76027 7.7C6.26464 7.40074 6.82722 7.21289 7.41021 7.14908C7.9932 7.08526 8.58309 7.14695 9.14027 7.33C10.3221 7.81959 11.3218 8.66552 12.0003 9.75C12.6892 8.65911 13.7037 7.8125 14.9003 7.33C15.4575 7.14759 16.0473 7.08624 16.6302 7.15005C17.2131 7.21386 17.7757 7.40135 18.2803 7.7C18.907 7.9745 19.4514 8.40748 19.8599 8.9563C20.2685 9.50512 20.5271 10.1509 20.6103 10.83C20.7703 12.65 19.5803 14.65 17.9203 16.51C18.327 16.1835 18.7989 15.9476 19.3042 15.8183C19.8095 15.6889 20.3366 15.6691 20.8503 15.76C21.2093 15.898 21.5303 16.119 21.7903 16.404L21.7893 16.403ZM11.0003 18.9C11.2223 18.966 11.4503 19.013 11.6803 19.04C12.1323 19.103 12.5903 19.097 13.0403 19.02C17.0103 15.89 19.2803 12.89 19.1103 11.02C19.0541 10.58 18.8818 10.1628 18.6112 9.81136C18.3406 9.45989 17.9813 9.18676 17.5703 9.02C17.2476 8.82113 16.8859 8.69408 16.5097 8.64749C16.1335 8.6009 15.7517 8.63586 15.3903 8.75C13.7103 9.32 12.7103 11.54 12.7103 11.54C12.6397 11.6603 12.5389 11.7601 12.4178 11.8294C12.2968 11.8987 12.1597 11.9351 12.0203 11.9351C11.8808 11.9351 11.7437 11.8987 11.6227 11.8294C11.5017 11.7601 11.4008 11.6603 11.3303 11.54C11.3203 11.51 10.3103 9.32 8.65026 8.75C8.28881 8.63586 7.90702 8.6009 7.53085 8.64749C7.15468 8.69408 6.79295 8.82113 6.47026 9.02C6.1034 9.1815 5.7794 9.42658 5.52416 9.73565C5.26891 10.0447 5.0895 10.4092 5.00027 10.8C4.74026 11.95 5.52027 13.56 7.15027 15.46C8.78494 15.3166 10.3602 14.7778 11.7403 13.89C11.8913 13.7801 12.0784 13.7314 12.2638 13.7536C12.4493 13.7759 12.6195 13.8675 12.7403 14.01C13.0287 14.3448 13.2336 14.7433 13.3379 15.1727C13.4422 15.6021 13.443 16.0502 13.3403 16.48C13.1465 17.0275 12.8373 17.527 12.4335 17.9446C12.0298 18.3621 11.541 18.688 11.0003 18.9ZM15.5203 6.12C15.6188 6.12046 15.7164 6.10124 15.8075 6.06346C15.8985 6.02568 15.981 5.97011 16.0503 5.9L17.0503 4.9C17.1666 4.75642 17.2258 4.57497 17.2166 4.39043C17.2073 4.20589 17.1303 4.03125 17.0003 3.9C16.8628 3.77701 16.6847 3.70901 16.5003 3.70901C16.3158 3.70901 16.1378 3.77701 16.0003 3.9L15.0003 4.9C14.8773 5.0375 14.8093 5.21551 14.8093 5.4C14.8093 5.58448 14.8773 5.76249 15.0003 5.9C15.068 5.96936 15.1489 6.02453 15.2381 6.0623C15.3274 6.10008 15.4233 6.11969 15.5203 6.12ZM8.18326 6.064C8.09201 6.02632 8.00934 5.97053 7.94027 5.9L7.00027 4.9C6.87728 4.76249 6.80928 4.58448 6.80928 4.4C6.80928 4.21551 6.87728 4.0375 7.00027 3.9C7.13777 3.77701 7.31578 3.70901 7.50027 3.70901C7.68475 3.70901 7.86276 3.77701 8.00027 3.9L9.00027 4.84C9.14072 4.98062 9.21961 5.17124 9.21961 5.36999C9.21961 5.56875 9.14072 5.75937 9.00027 5.9C8.85742 6.03717 8.66826 6.11569 8.47027 6.12C8.3718 6.12088 8.27418 6.10183 8.18326 6.064Z" fill="#252525" />
                            </g>
                        </svg>

                        <span class="Gabby_Johnson"><?php if($recent_donation_data['dont_display_name']=='No'){ echo ' Anonymous'; }else{ echo $recent_donation_data['name']; } ?></span>

                        <p class="r_100 " style="margin-left: 25px;"> $<?php echo number_format($recent_donation_data['ammount']);  ?>  <br>
                            <li class="recent_donation " style="margin-left: 15px;">Top donation</li>
                            </h1>
                        </p>

                            
                            <?php
                        }
                        ?>
                  
                        <!--<div class=" see_all_top_btn pt-4">-->
                        <!--    <a href="fundraiser.php    ">See all</a>-->



                        <!--    <a href="#"> <i class="fa-solid fa-star"></i>-->
                        <!--        <span> See top</a></span>-->

                        <!--</div>-->
                        <?php
                            // Pull every donation for this fundraiser (used by the See All / See Top modal below)
                            $all_donations_q = mysqli_query($conn, "SELECT * FROM `donations` WHERE `fundraiser_id`='" . intval($_GET['id']) . "' ORDER BY `id` DESC");
                            $all_donations = [];
                            while ($d = mysqli_fetch_assoc($all_donations_q)) { $all_donations[] = $d; }
                            $top_donations = $all_donations;
                            usort($top_donations, function($a, $b){
                                return (float)$b['donated_amount'] <=> (float)$a['donated_amount'];
                            });
                            $total_donations_count = count($all_donations);

                            function eg_render_donation_row($d) {
                                $name = (isset($d['dont_display_name']) && $d['dont_display_name'] === 'No' && !empty($d['name'])) ? $d['name'] : 'Anonymous';
                                $initial = strtoupper(substr($name, 0, 1) ?: 'A');
                                $amount = (float)$d['donated_amount'];
                                $timeAgo = 'recently';
                                if (!empty($d['createDate'])) {
                                    try {
                                        $date = new DateTime($d['createDate']);
                                        $diff = (new DateTime())->diff($date);
                                        if      ($diff->y > 0) $timeAgo = $diff->y.' year' .($diff->y>1?'s':'').' ago';
                                        elseif  ($diff->m > 0) $timeAgo = $diff->m.' month'.($diff->m>1?'s':'').' ago';
                                        elseif  ($diff->d > 0) $timeAgo = $diff->d.' day'  .($diff->d>1?'s':'').' ago';
                                        elseif  ($diff->h > 0) $timeAgo = $diff->h.' hour' .($diff->h>1?'s':'').' ago';
                                        elseif  ($diff->i > 0) $timeAgo = $diff->i.' min'  .($diff->i>1?'s':'').' ago';
                                        else                   $timeAgo = 'just now';
                                    } catch (Exception $e) {}
                                }
                                ?>
                                <div class="eg-donation-row">
                                    <div class="eg-donation-avatar"><?= htmlspecialchars($initial) ?></div>
                                    <div class="eg-donation-info">
                                        <div class="eg-donation-name"><?= htmlspecialchars($name) ?></div>
                                        <div class="eg-donation-meta"><strong>$<?= number_format($amount, 2) ?></strong> <span class="eg-dot">&middot;</span> <?= htmlspecialchars($timeAgo) ?></div>
                                    </div>
                                </div>
                                <?php
                            }
                        ?>
                        <div class="see_all_top_btn pt-4">
                            <a href="#" class="eg-open-modal" data-eg-pill="all">See all</a>
                            <a href="#" class="eg-open-modal" data-eg-pill="top"><i class="fa-solid fa-trophy"></i> See top</a>
                        </div>

                        <!-- ============================================================
                             Donations Modal — custom (no Bootstrap dependency) so it
                             doesn't break on pages that have an older Bootstrap version.
                             Backdrop covers ONLY behind the modal; modal content sits on
                             top with full opacity. Closes on X click, backdrop click, or Esc.
                             ============================================================ -->
                        <style>
                            .eg-modal-backdrop {
                                display: none;
                                position: fixed;
                                inset: 0;
                                background: rgba(20, 20, 20, 0.55);
                                z-index: 1100;
                                opacity: 0;
                                transition: opacity 0.18s ease;
                            }
                            .eg-modal-backdrop.eg-open { display: block; opacity: 1; }
                            .eg-modal {
                                position: fixed;
                                inset: 0;
                                z-index: 1101;
                                display: none;
                                align-items: center;
                                justify-content: center;
                                padding: 24px;
                                pointer-events: none;
                            }
                            .eg-modal.eg-open { display: flex; }
                            .eg-modal-card {
                                background: #ffffff;
                                width: 100%;
                                max-width: 520px;
                                max-height: 80vh;
                                border-radius: 18px;
                                box-shadow: 0 24px 60px rgba(0,0,0,0.20);
                                display: flex;
                                flex-direction: column;
                                overflow: hidden;
                                pointer-events: auto;
                                transform: translateY(20px);
                                opacity: 0;
                                transition: transform 0.22s ease, opacity 0.22s ease;
                            }
                            .eg-modal.eg-open .eg-modal-card {
                                transform: translateY(0);
                                opacity: 1;
                            }
                            .eg-modal-header {
                                display: flex;
                                align-items: center;
                                justify-content: space-between;
                                padding: 20px 24px 8px;
                            }
                            .eg-modal-title {
                                font-size: 22px;
                                font-weight: 700;
                                color: #252525;
                                margin: 0;
                            }
                            .eg-modal-title-count {
                                display: inline-block;
                                background: #f4f0e7;
                                color: #555;
                                font-size: 14px;
                                font-weight: 600;
                                border-radius: 999px;
                                padding: 2px 10px;
                                margin-left: 6px;
                            }
                            .eg-modal-close {
                                background: transparent;
                                border: none;
                                font-size: 28px;
                                line-height: 1;
                                color: #6c6c6c;
                                cursor: pointer;
                                padding: 0 4px;
                            }
                            .eg-modal-close:hover { color: #252525; }
                            .eg-modal-tabs {
                                display: flex;
                                gap: 8px;
                                padding: 4px 24px 12px;
                                border-bottom: 1px solid #f1ece2;
                            }
                            .eg-tab-btn {
                                background: transparent;
                                border: none;
                                font-weight: 600;
                                color: #6c6c6c;
                                font-size: 15px;
                                padding: 6px 18px;
                                border-radius: 999px;
                                cursor: pointer;
                                transition: background 0.15s, color 0.15s;
                            }
                            .eg-tab-btn:hover { color: #252525; }
                            .eg-tab-btn.eg-active {
                                background: #252525;
                                color: #fff;
                            }
                            .eg-modal-body {
                                overflow-y: auto;
                                padding: 8px 24px 20px;
                                flex-grow: 1;
                            }
                            .eg-tab-pane { display: none; }
                            .eg-tab-pane.eg-active { display: block; }
                            .eg-donation-row {
                                display: flex;
                                align-items: flex-start;
                                gap: 14px;
                                padding: 12px 0;
                                border-bottom: 1px solid #f4f0e7;
                            }
                            .eg-donation-row:last-child { border-bottom: none; }
                            .eg-donation-avatar {
                                flex-shrink: 0;
                                width: 40px;
                                height: 40px;
                                line-height: 40px;
                                border-radius: 50%;
                                background: #f4f0e7;
                                color: #5f8f84;
                                text-align: center;
                                font-weight: 700;
                                font-size: 15px;
                            }
                            .eg-donation-info { flex-grow: 1; min-width: 0; }
                            .eg-donation-name { font-weight: 700; color: #252525; font-size: 15px; }
                            .eg-donation-meta { color: #555; font-size: 14px; }
                            .eg-donation-meta strong { color: #252525; }
                            .eg-dot { color: #c0bdb8; margin: 0 4px; }
                            .eg-empty {
                                text-align: center;
                                padding: 28px 0;
                                color: #8a8a8a;
                                font-style: italic;
                            }
                            /* Donate sidebar follows the scroller (sticky) so Donate/Share/Save stay
                               visible as the user scrolls down the page. No inner scrollbar — if the
                               sidebar is taller than the viewport on a small laptop, the bottom (See
                               all/See top) simply sits below the fold and becomes reachable by
                               scrolling further (the page itself keeps scrolling under the sticky
                               sidebar). On phones/tablets the column stacks, so sticky is dropped. */
                            .fundraiser_profile_sticky_sidebar,
                            .fundraiser_sticky_sidebar {
                                position: sticky;
                                top: 90px;
                                align-self: flex-start;
                            }
                            @media (max-width: 991px) {
                                .fundraiser_profile_sticky_sidebar,
                                .fundraiser_sticky_sidebar {
                                    position: static;
                                    top: auto;
                                }
                            }
                        </style>

                        <div class="eg-modal-backdrop" id="egDonationsBackdrop"></div>
                        <div class="eg-modal" id="egDonationsModal" role="dialog" aria-modal="true" aria-labelledby="egDonationsTitle">
                            <div class="eg-modal-card">
                                <div class="eg-modal-header">
                                    <h2 class="eg-modal-title" id="egDonationsTitle">
                                        Donations <span class="eg-modal-title-count"><?= $total_donations_count ?></span>
                                    </h2>
                                    <button type="button" class="eg-modal-close" aria-label="Close" data-eg-close>&times;</button>
                                </div>
                                <div class="eg-modal-tabs" role="tablist">
                                    <button type="button" class="eg-tab-btn eg-active" data-eg-tab="all">All</button>
                                    <button type="button" class="eg-tab-btn" data-eg-tab="top">Top</button>
                                </div>
                                <div class="eg-modal-body">
                                    <div class="eg-tab-pane eg-active" data-eg-pane="all">
                                        <?php if (empty($all_donations)): ?>
                                            <div class="eg-empty">No donations yet</div>
                                        <?php else: foreach ($all_donations as $d) { eg_render_donation_row($d); } endif; ?>
                                    </div>
                                    <div class="eg-tab-pane" data-eg-pane="top">
                                        <?php if (empty($top_donations)): ?>
                                            <div class="eg-empty">No donations yet</div>
                                        <?php else: foreach ($top_donations as $d) { eg_render_donation_row($d); } endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                        (function(){
                            var modal    = document.getElementById('egDonationsModal');
                            var backdrop = document.getElementById('egDonationsBackdrop');
                            if (!modal || !backdrop) return;

                            function openModal(pill) {
                                modal.classList.add('eg-open');
                                backdrop.classList.add('eg-open');
                                document.body.style.overflow = 'hidden';
                                switchTab(pill || 'all');
                            }
                            function closeModal() {
                                modal.classList.remove('eg-open');
                                backdrop.classList.remove('eg-open');
                                document.body.style.overflow = '';
                            }
                            function switchTab(name) {
                                modal.querySelectorAll('.eg-tab-btn').forEach(function(btn){
                                    btn.classList.toggle('eg-active', btn.getAttribute('data-eg-tab') === name);
                                });
                                modal.querySelectorAll('.eg-tab-pane').forEach(function(pane){
                                    pane.classList.toggle('eg-active', pane.getAttribute('data-eg-pane') === name);
                                });
                            }

                            // Open buttons
                            document.querySelectorAll('.eg-open-modal').forEach(function(a){
                                a.addEventListener('click', function(e){
                                    e.preventDefault();
                                    openModal(a.getAttribute('data-eg-pill') || 'all');
                                });
                            });
                            // X button
                            modal.querySelectorAll('[data-eg-close]').forEach(function(btn){
                                btn.addEventListener('click', closeModal);
                            });
                            // Click backdrop to close (but NOT click inside the card)
                            backdrop.addEventListener('click', closeModal);
                            // Escape key
                            document.addEventListener('keydown', function(e){
                                if (e.key === 'Escape' && modal.classList.contains('eg-open')) closeModal();
                            });
                            // Tab switching
                            modal.querySelectorAll('.eg-tab-btn').forEach(function(btn){
                                btn.addEventListener('click', function(){
                                    switchTab(btn.getAttribute('data-eg-tab'));
                                });
                            });
                        })();
                        </script>

                    </div>

                </div>

            </div>

        </div>
        </div>
    </section>
    <section class="top_heading_section bg_color_how_it_work">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12">
                    <h1 class="Top_heading">How It Works</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="Crowd_funding_three_grid_section bg-white">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="grid-item-wrapper">
                        <img src="./assets/images/verified.png" alt="" srcset="./assets/images/verified.png">
                        <h3>Verified</h3>
                        <p>We provide funding opportunities for bill-types that are easily verifiable by our team, including utilities, medical, home, car, and more.</p>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="grid-item-wrapper">
                        <img src="./assets/images/secure.png" alt="" srcset="./assets/images/secure.png">
                        <h3>Secure</h3>
                        <p>Fundraisers are authenticated by our internal staff firsthand before being approved for public fundraising.</p>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="grid-item-wrapper">
                        <img src="./assets/images/transparent.png" alt="" srcset="./assets/images/transparent   .png">
                        <h3>Transparent</h3>
                        <p>Once the fundraiser is over, our internal team will use the money raised in escrow to pay off the bill directly.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="top_heading_section   bg_color_fundraisers  mt-5 ">
        <div class="container-xl">
            <div class="row">
                <div class="col-xxl-12">
                    <h1 class="Top_heading">Other fundraisers</h1>
                    <p class="top_paragraph">Customize the fundraisers that appear first</p>
                </div>
            </div>
        </div>
    </section>
    <section class="fund_raisers_section pt-5 bg_color_fundraisers">
        <div class="container-xl">
          <form action="">
                <div class="row justify-content-center">
                    <div class="col-xxl-10">
                        <div class="search_filters">
                            <a href="fundraiser.php" class="reset_filters" id="reset_filters">Reset Priorities</a>
                            <!-- <select name="Area" class="fund_raise_filter" id="Area">
                                <option value="" selected disabled>Area</option>
                            </select> -->
                            <div>
                                <div class="fund_raise_filter d-flex gap-3" id="Select_area_dropdown">
                                    <span>Area</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                                <div id="area_dropdown" class="Area_drop_down" style="display:none">
                                    <form action="" method="post">
                                        <div class="search_area_field_wrapper">
                                            <button type="submit">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                            </button>
                                            <input type="text" name="search_area" id="search_area" placeholder="write state here..">
                                        </div>
                                    </form>
                                    <div id="Searc_results" class="search_results_wrapper">
                                        <div class="search_main_heading">
                                            Near you
                                        </div>
                                              <div id="search_results_data" style="max-height:300px;overflow-y:scroll">
                                            <?php
                                            
                                                $Qss = "SELECT * FROM states order by id desc";
                                                $rssqq=mysqli_query($conn,$Qss);
                                                while($locations=mysqli_fetch_assoc($rssqq)){
                                                    ?>
                                                      
                                                            <div class="search_result_item location_item" data-state='<?php echo $locations['state'] ?>'>
                                                                    <i class="fa-solid fa-location-dot"></i> <?php echo $locations['state'] ?>
                                                            </div>
                                                    
                                                    <?php 
                                                }
                                            ?>
                                      
                                      
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="fund_raise_filter d-flex gap-3" id="Select_bill_type_dropdown">
                                    <span>Bill Type</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                                <div id="area_bill_type_dropdown" class="Area_drop_down" style="display:none">

                                    <div id="Searc_bill_type_results" class="search_results_wrapper">

                                        <div id="search_results_data">
                                            <div class="search_result_item bill_type_item" data-bill_type="Medical">
                                                Medical
                                            </div>
                                            <div class="search_result_item bill_type_item" data-bill_type="Utilties (other)">
                                                Living Expenses
                                            </div>
                                            <div class="search_result_item bill_type_item" data-bill_type="Memorial Costs">
                                                 Memorial
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div>
                                <div class="fund_raise_filter d-flex gap-3" id="Select_Medical_dropdown">
                                    <span>Medical</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                                <div id="area_Medical_dropdown" class="Area_drop_down" style="display:none">

                                    <div id="Searc_Medical_results" class="search_results_wrapper">

                                        <div id="search_results_data">
                                            <div class="search_result_item Medical_item"  data-medical="Cancer">
                                                Cancer
                                            </div>
                                            <div class="search_result_item Medical_item"  data-medical="Mental Health">
                                                Mental Health
                                            </div>
                                            <div class="search_result_item Medical_item"  data-medical="Pharmaceuticals">
                                                Pharmaceuticals
                                            </div>
                                            <div class="search_result_item Medical_item"  data-medical="Medical">
                                                Etc
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="fund_raise_filter d-flex gap-3" id="Select_Religion_dropdown">
                                    <span>Religion</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                                <div id="area_Religion_dropdown" class="Area_drop_down" style="display:none">

                                    <div id="Searc_Medical_results" class="search_results_wrapper">

                                        <div id="search_results_data">
                                            <div class="search_result_item  Religion_item" data-religion="Christianity">
                                                Christianity
                                            </div>
                                            <div class="search_result_item Religion_item" data-religion="Jewish">
                                                Jewish
                                            </div>
                                            <div class="search_result_item Religion_item" data-religion="Muslim">
                                                Muslim
                                            </div>
                                            <div class="search_result_item Religion_item" data-religion="Buddhist">
                                                Buddhist
                                            </div>
                                            <div class="search_result_item Religion_item" data-religion="Others">
                                                Others
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="fund_raise_filter d-flex gap-3" id="Select_University_dropdown">
                                    <span>University</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                                <div id="area_University_dropdown" class="Area_drop_down" style="display:none">

                                    <div id="Searc_Medical_results" class="search_results_wrapper">

                                        <div id="search_results_data">
                                            <div class="search_result_item university_item" data-university="name 1">
                                                name 1
                                            </div>
                                            <div class="search_result_item university_item" data-university="name 2">
                                                name 2
                                            </div>
                                            <div class="search_result_item university_item" data-university="name 3">
                                                name 3
                                            </div>
                                            <div class="search_result_item university_item" data-university="name 4">
                                                name 4
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="fund_raise_filter d-flex gap-3" id="Select_Interests_dropdown">
                                    <span>Interests</span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                                <div id="area_Interests_dropdown" class="Area_drop_down" style="display:none">

                                    <div id="Searc_Medical_results" class="search_results_wrapper">

                                        <div id="search_results_data">
                                            <div class="search_result_item interest_item" data-interest_item="Sports">
                                                Sports
                                            </div>
                                            <div class="search_result_item interest_item" data-interest_item="Exercise">
                                                Exercise
                                            </div>
                                            <div class="search_result_item interest_item" data-interest_item="Cooking/Baking">
                                                Cooking/Baking
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </form>

            <div class="fund_raisers_grid ">
                <div class="row">
                    <?php 
                    $Q="SELECT * FROM fund_raise_applications where status='2'order by id desc limit 3";
                    $re=mysqli_query($conn,$Q);
                    while($row=mysqli_fetch_assoc($re)){
                        ?>
                        
                        <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 mt-4">
                        <div class="fund_raisers_grid_item">
                            <h4 class="fund_raisers_grid_item_heading">
                                <?php
                                
                                $SQsL="SELECT * FROM donee_information where application_id='".$row['id']."'";
                                $ress=mysqli_query($conn,$SQsL);
                                $rowsn=mysqli_fetch_assoc($ress);
                                echo $rowsn['fname'];
                                
                                ?>
                                
                                </h4>
                            <div class="grid_image_wrapper">
                                        <a href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>">  <?php
                                        if($row['cover_photo']){
                                            ?>
                                                  <img src="<?php echo $row['cover_photo']; ?>" alt="" srcset="<?php echo $row['cover_photo']; ?>">
                                            <?php
                                        }else{
                                            ?>
                                                  <img src="./assets/images/dummy_girl.png" alt="" srcset="./assets/images/dummy_girl.png">
                                            <?php
                                        }
                                        ?></a>
                                <div class="location_bedge">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <?php echo $row['state'] ?>
                                </div>
                                                     <svg width="52" height="41" viewBox="0 0 52 41" fill="none" xmlns="http://www.w3.org/2000/svg" class="verified_tag">
  <path d="M40 15.6003L30.4208 27.2384C27.518 27.8131 21.2771 28.6177 19.5354 27.2384C17.3583 25.5142 16.052 24.2211 13.4395 21.2038C10.827 18.1865 12.5687 16.4624 12.5687 14.3072C12.5687 12.152 20.8416 14.3072 22.5833 14.3072C24.325 14.3072 29.55 9.99676 30.4208 9.13468C31.1175 8.44501 35.3555 10.5715 37.3875 11.7209L40 15.6003Z" fill="#219D80" />
  <path d="M17.9636 41L13.4727 34.7524L4.96364 33.1905L5.79091 25.9667L0 20.5L5.79091 15.0333L4.96364 7.80952L13.4727 6.24762L17.9636 0L26 2.83095L34.0364 0L38.5273 6.24762L47.0364 7.80952L46.2091 15.0333L52 20.5L46.2091 25.9667L47.0364 33.1905L38.5273 34.7524L34.0364 41L26 38.169L17.9636 41ZM23.5182 27.431L36.8727 16.4L33.5636 13.569L23.5182 21.8667L18.4364 17.7667L15.1273 20.5L23.5182 27.431Z" fill="#FFCC4A" />
</svg>
                            </div>
                            <div class="fund_raisers_grid_item_details_wrapper">
                               <a style="text-decoration:none;" href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>">
                                   <h1 class="fund_raisers_grid_item_title">
                                    <?php echo $row['fundraiser_title']; ?>
                                </h1>
                               </a> 
                                <div class="fund_raisers_grid_item_medical_icons_wrapper">
                                    <span class="fund_raisers_grid_item_medical_icons_title"><?php echo $row['what_best_desc']; ?>:</span>
                                    <span class="fund_raisers_grid_item_medical_icon">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.66 2.66602H22.34C23.8853 2.66602 24.6573 2.66602 25.2813 2.88335C25.8694 3.09231 26.4015 3.43383 26.8364 3.88146C27.2714 4.32909 27.5974 4.87081 27.7893 5.46468C28 6.10735 28 6.90202 28 8.49268V27.1647C28 28.3087 26.6867 28.9167 25.856 28.1567C25.623 27.9413 25.3173 27.8218 25 27.8218C24.6827 27.8218 24.377 27.9413 24.144 28.1567L23.5 28.746C23.0917 29.1236 22.5561 29.3333 22 29.3333C21.4439 29.3333 20.9083 29.1236 20.5 28.746C20.0917 28.3685 19.5561 28.1588 19 28.1588C18.4439 28.1588 17.9083 28.3685 17.5 28.746C17.0917 29.1236 16.5561 29.3333 16 29.3333C15.4439 29.3333 14.9083 29.1236 14.5 28.746C14.0917 28.3685 13.5561 28.1588 13 28.1588C12.4439 28.1588 11.9083 28.3685 11.5 28.746C11.0917 29.1236 10.5561 29.3333 10 29.3333C9.44391 29.3333 8.90828 29.1236 8.5 28.746L7.856 28.1567C7.62295 27.9413 7.3173 27.8218 7 27.8218C6.6827 27.8218 6.37705 27.9413 6.144 28.1567C5.31333 28.9167 4 28.3087 4 27.1647V8.49268C4 6.90202 4 6.10602 4.21067 5.46602C4.61067 4.24868 5.53733 3.29402 6.71867 2.88335C7.34267 2.66602 8.11467 2.66602 9.66 2.66602ZM9.33333 8.99935C9.06812 8.99935 8.81376 9.10471 8.62623 9.29224C8.43869 9.47978 8.33333 9.73413 8.33333 9.99935C8.33333 10.2646 8.43869 10.5189 8.62623 10.7065C8.81376 10.894 9.06812 10.9993 9.33333 10.9993H10C10.2652 10.9993 10.5196 10.894 10.7071 10.7065C10.8946 10.5189 11 10.2646 11 9.99935C11 9.73413 10.8946 9.47978 10.7071 9.29224C10.5196 9.10471 10.2652 8.99935 10 8.99935H9.33333ZM14 8.99935C13.7348 8.99935 13.4804 9.10471 13.2929 9.29224C13.1054 9.47978 13 9.73413 13 9.99935C13 10.2646 13.1054 10.5189 13.2929 10.7065C13.4804 10.894 13.7348 10.9993 14 10.9993H22.6667C22.9319 10.9993 23.1862 10.894 23.3738 10.7065C23.5613 10.5189 23.6667 10.2646 23.6667 9.99935C23.6667 9.73413 23.5613 9.47978 23.3738 9.29224C23.1862 9.10471 22.9319 8.99935 22.6667 8.99935H14ZM9.33333 13.666C9.06812 13.666 8.81376 13.7714 8.62623 13.9589C8.43869 14.1464 8.33333 14.4008 8.33333 14.666C8.33333 14.9312 8.43869 15.1856 8.62623 15.3731C8.81376 15.5607 9.06812 15.666 9.33333 15.666H10C10.2652 15.666 10.5196 15.5607 10.7071 15.3731C10.8946 15.1856 11 14.9312 11 14.666C11 14.4008 10.8946 14.1464 10.7071 13.9589C10.5196 13.7714 10.2652 13.666 10 13.666H9.33333ZM14 13.666C13.7348 13.666 13.4804 13.7714 13.2929 13.9589C13.1054 14.1464 13 14.4008 13 14.666C13 14.9312 13.1054 15.1856 13.2929 15.3731C13.4804 15.5607 13.7348 15.666 14 15.666H22.6667C22.9319 15.666 23.1862 15.5607 23.3738 15.3731C23.5613 15.1856 23.6667 14.9312 23.6667 14.666C23.6667 14.4008 23.5613 14.1464 23.3738 13.9589C23.1862 13.7714 22.9319 13.666 22.6667 13.666H14ZM9.33333 18.3327C9.06812 18.3327 8.81376 18.438 8.62623 18.6256C8.43869 18.8131 8.33333 19.0675 8.33333 19.3327C8.33333 19.5979 8.43869 19.8523 8.62623 20.0398C8.81376 20.2273 9.06812 20.3327 9.33333 20.3327H10C10.2652 20.3327 10.5196 20.2273 10.7071 20.0398C10.8946 19.8523 11 19.5979 11 19.3327C11 19.0675 10.8946 18.8131 10.7071 18.6256C10.5196 18.438 10.2652 18.3327 10 18.3327H9.33333ZM14 18.3327C13.7348 18.3327 13.4804 18.438 13.2929 18.6256C13.1054 18.8131 13 19.0675 13 19.3327C13 19.5979 13.1054 19.8523 13.2929 20.0398C13.4804 20.2273 13.7348 20.3327 14 20.3327H22.6667C22.9319 20.3327 23.1862 20.2273 23.3738 20.0398C23.5613 19.8523 23.6667 19.5979 23.6667 19.3327C23.6667 19.0675 23.5613 18.8131 23.3738 18.6256C23.1862 18.438 22.9319 18.3327 22.6667 18.3327H14Z" fill="black" />
                                            <path d="M13.333 5.58941C13.3923 5.59168 13.4698 5.59395 13.5655 5.59622C13.6613 5.59849 13.757 5.59963 13.8527 5.59963C13.9622 5.59963 14.0682 5.59849 14.1707 5.59622C14.2733 5.59395 14.3463 5.59282 14.3896 5.59282C14.6722 5.59282 14.8831 5.64277 15.0222 5.74267C15.1635 5.84257 15.2342 5.97085 15.2342 6.12751C15.2342 6.20698 15.2102 6.28758 15.1624 6.36932C15.1145 6.45106 15.0404 6.52371 14.9401 6.58728C14.8398 6.65086 14.7099 6.6974 14.5503 6.72692V6.73373C14.7646 6.74962 14.9344 6.78822 15.0598 6.84952C15.1851 6.91083 15.2752 6.98462 15.3299 7.07089C15.3846 7.15717 15.412 7.24686 15.412 7.33994C15.412 7.48298 15.3744 7.60332 15.2991 7.70095C15.2239 7.79858 15.1156 7.8735 14.9743 7.92573C14.833 7.97568 14.6643 8.00065 14.4682 8.00065C14.4135 8.00065 14.3349 7.99952 14.2323 7.99725C14.1297 7.9927 14.0055 7.99043 13.8596 7.99043C13.7593 7.99043 13.6613 7.99157 13.5655 7.99384C13.4698 7.99384 13.3923 7.99611 13.333 8.00065V7.93254C13.406 7.928 13.4607 7.91891 13.4971 7.90529C13.5336 7.89167 13.5575 7.86442 13.5689 7.82355C13.5826 7.78269 13.5895 7.72138 13.5895 7.63965V5.95042C13.5895 5.86641 13.5826 5.80511 13.5689 5.76651C13.5575 5.72564 13.5325 5.69839 13.4937 5.68477C13.4572 5.66888 13.4037 5.6598 13.333 5.65753V5.58941ZM14.3451 5.65753C14.2562 5.65753 14.1981 5.67683 14.1707 5.71542C14.1457 5.75402 14.1331 5.83235 14.1331 5.95042V7.63965C14.1331 7.71911 14.1388 7.77928 14.1502 7.82015C14.1639 7.86102 14.1867 7.88826 14.2186 7.90189C14.2528 7.91551 14.303 7.92232 14.3691 7.92232C14.5332 7.92232 14.6529 7.87123 14.7281 7.76906C14.8056 7.66462 14.8444 7.51704 14.8444 7.32632C14.8444 7.1515 14.7999 7.0164 14.711 6.92104C14.6244 6.82568 14.4796 6.778 14.2767 6.778H13.9861C13.9861 6.778 13.9861 6.76892 13.9861 6.75076C13.9861 6.73032 13.9861 6.72011 13.9861 6.72011H14.2802C14.3873 6.72011 14.4694 6.69513 14.5264 6.64518C14.5833 6.59296 14.6232 6.52485 14.646 6.44084C14.6688 6.35456 14.6802 6.26261 14.6802 6.16498C14.6802 5.99696 14.654 5.87095 14.6016 5.78694C14.5492 5.70067 14.4637 5.65753 14.3451 5.65753Z" fill="white" />
                                            <path d="M16.034 5.36123C16.1298 5.36123 16.205 5.38507 16.2597 5.43275C16.3167 5.47816 16.3452 5.54173 16.3452 5.62347C16.3452 5.70521 16.3167 5.76991 16.2597 5.81759C16.205 5.863 16.1298 5.88571 16.034 5.88571C15.9383 5.88571 15.8619 5.863 15.8049 5.81759C15.7502 5.76991 15.7229 5.70521 15.7229 5.62347C15.7229 5.54173 15.7502 5.47816 15.8049 5.43275C15.8619 5.38507 15.9383 5.36123 16.034 5.36123ZM16.3007 6.20244V7.68392C16.3007 7.77928 16.3167 7.84399 16.3486 7.87805C16.3828 7.9121 16.4398 7.92913 16.5196 7.92913V8.00065C16.4785 7.99838 16.4147 7.99611 16.3281 7.99384C16.2415 7.9893 16.1537 7.98703 16.0648 7.98703C15.9759 7.98703 15.8858 7.9893 15.7947 7.99384C15.7035 7.99611 15.6351 7.99838 15.5895 8.00065V7.92913C15.6693 7.92913 15.7251 7.9121 15.757 7.87805C15.7912 7.84399 15.8083 7.77928 15.8083 7.68392V6.61112C15.8083 6.50895 15.7924 6.43403 15.7605 6.38635C15.7308 6.3364 15.6738 6.31142 15.5895 6.31142V6.2399C15.6624 6.24671 15.7331 6.25012 15.8015 6.25012C15.8972 6.25012 15.9861 6.24671 16.0682 6.2399C16.1526 6.23082 16.2301 6.21833 16.3007 6.20244Z" fill="white" />
                                            <path d="M17.3656 5.33398V7.68392C17.3656 7.77928 17.3816 7.84399 17.4135 7.87805C17.4477 7.9121 17.5047 7.92913 17.5844 7.92913V8.00065C17.5411 7.99838 17.4762 7.99611 17.3895 7.99384C17.3029 7.9893 17.2152 7.98703 17.1263 7.98703C17.0373 7.98703 16.9473 7.9893 16.8561 7.99384C16.7672 7.99611 16.7 7.99838 16.6544 8.00065V7.92913C16.7342 7.92913 16.79 7.9121 16.8219 7.87805C16.8561 7.84399 16.8732 7.77928 16.8732 7.68392V5.74267C16.8732 5.6405 16.8573 5.56557 16.8254 5.51789C16.7957 5.46794 16.7387 5.44297 16.6544 5.44297V5.37145C16.7273 5.37826 16.798 5.38166 16.8664 5.38166C16.9598 5.38166 17.0487 5.37826 17.1331 5.37145C17.2174 5.36237 17.2949 5.34988 17.3656 5.33398Z" fill="white" />
                                            <path d="M18.4475 5.33398V7.68392C18.4475 7.77928 18.4635 7.84399 18.4954 7.87805C18.5296 7.9121 18.5866 7.92913 18.6663 7.92913V8.00065C18.623 7.99838 18.5581 7.99611 18.4714 7.99384C18.3848 7.9893 18.2971 7.98703 18.2082 7.98703C18.1192 7.98703 18.0292 7.9893 17.938 7.99384C17.8491 7.99611 17.7819 7.99838 17.7363 8.00065V7.92913C17.8161 7.92913 17.8719 7.9121 17.9038 7.87805C17.938 7.84399 17.9551 7.77928 17.9551 7.68392V5.74267C17.9551 5.6405 17.9392 5.56557 17.9072 5.51789C17.8776 5.46794 17.8206 5.44297 17.7363 5.44297V5.37145C17.8092 5.37826 17.8799 5.38166 17.9483 5.38166C18.0417 5.38166 18.1306 5.37826 18.215 5.37145C18.2993 5.36237 18.3768 5.34988 18.4475 5.33398Z" fill="white" />
                                        </svg>
                                    </span>
                                    <span class="fund_raisers_grid_item_medical_icon">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.3" fill-rule="evenodd" clip-rule="evenodd" d="M9.66 2.66602H22.34C23.8853 2.66602 24.6573 2.66602 25.2813 2.88335C25.8694 3.09231 26.4015 3.43383 26.8364 3.88146C27.2714 4.32909 27.5974 4.87081 27.7893 5.46468C28 6.10735 28 6.90202 28 8.49268V27.1647C28 28.3087 26.6867 28.9167 25.856 28.1567C25.623 27.9413 25.3173 27.8218 25 27.8218C24.6827 27.8218 24.377 27.9413 24.144 28.1567L23.5 28.746C23.0917 29.1236 22.5561 29.3333 22 29.3333C21.4439 29.3333 20.9083 29.1236 20.5 28.746C20.0917 28.3685 19.5561 28.1588 19 28.1588C18.4439 28.1588 17.9083 28.3685 17.5 28.746C17.0917 29.1236 16.5561 29.3333 16 29.3333C15.4439 29.3333 14.9083 29.1236 14.5 28.746C14.0917 28.3685 13.5561 28.1588 13 28.1588C12.4439 28.1588 11.9083 28.3685 11.5 28.746C11.0917 29.1236 10.5561 29.3333 10 29.3333C9.44391 29.3333 8.90828 29.1236 8.5 28.746L7.856 28.1567C7.62295 27.9413 7.3173 27.8218 7 27.8218C6.6827 27.8218 6.37705 27.9413 6.144 28.1567C5.31333 28.9167 4 28.3087 4 27.1647V8.49268C4 6.90202 4 6.10602 4.21067 5.46602C4.61067 4.24868 5.53733 3.29402 6.71867 2.88335C7.34267 2.66602 8.11467 2.66602 9.66 2.66602ZM9.33333 8.99935C9.06812 8.99935 8.81376 9.10471 8.62623 9.29224C8.43869 9.47978 8.33333 9.73413 8.33333 9.99935C8.33333 10.2646 8.43869 10.5189 8.62623 10.7065C8.81376 10.894 9.06812 10.9993 9.33333 10.9993H10C10.2652 10.9993 10.5196 10.894 10.7071 10.7065C10.8946 10.5189 11 10.2646 11 9.99935C11 9.73413 10.8946 9.47978 10.7071 9.29224C10.5196 9.10471 10.2652 8.99935 10 8.99935H9.33333ZM14 8.99935C13.7348 8.99935 13.4804 9.10471 13.2929 9.29224C13.1054 9.47978 13 9.73413 13 9.99935C13 10.2646 13.1054 10.5189 13.2929 10.7065C13.4804 10.894 13.7348 10.9993 14 10.9993H22.6667C22.9319 10.9993 23.1862 10.894 23.3738 10.7065C23.5613 10.5189 23.6667 10.2646 23.6667 9.99935C23.6667 9.73413 23.5613 9.47978 23.3738 9.29224C23.1862 9.10471 22.9319 8.99935 22.6667 8.99935H14ZM9.33333 13.666C9.06812 13.666 8.81376 13.7714 8.62623 13.9589C8.43869 14.1464 8.33333 14.4008 8.33333 14.666C8.33333 14.9312 8.43869 15.1856 8.62623 15.3731C8.81376 15.5607 9.06812 15.666 9.33333 15.666H10C10.2652 15.666 10.5196 15.5607 10.7071 15.3731C10.8946 15.1856 11 14.9312 11 14.666C11 14.4008 10.8946 14.1464 10.7071 13.9589C10.5196 13.7714 10.2652 13.666 10 13.666H9.33333ZM14 13.666C13.7348 13.666 13.4804 13.7714 13.2929 13.9589C13.1054 14.1464 13 14.4008 13 14.666C13 14.9312 13.1054 15.1856 13.2929 15.3731C13.4804 15.5607 13.7348 15.666 14 15.666H22.6667C22.9319 15.666 23.1862 15.5607 23.3738 15.3731C23.5613 15.1856 23.6667 14.9312 23.6667 14.666C23.6667 14.4008 23.5613 14.1464 23.3738 13.9589C23.1862 13.7714 22.9319 13.666 22.6667 13.666H14ZM9.33333 18.3327C9.06812 18.3327 8.81376 18.438 8.62623 18.6256C8.43869 18.8131 8.33333 19.0675 8.33333 19.3327C8.33333 19.5979 8.43869 19.8523 8.62623 20.0398C8.81376 20.2273 9.06812 20.3327 9.33333 20.3327H10C10.2652 20.3327 10.5196 20.2273 10.7071 20.0398C10.8946 19.8523 11 19.5979 11 19.3327C11 19.0675 10.8946 18.8131 10.7071 18.6256C10.5196 18.438 10.2652 18.3327 10 18.3327H9.33333ZM14 18.3327C13.7348 18.3327 13.4804 18.438 13.2929 18.6256C13.1054 18.8131 13 19.0675 13 19.3327C13 19.5979 13.1054 19.8523 13.2929 20.0398C13.4804 20.2273 13.7348 20.3327 14 20.3327H22.6667C22.9319 20.3327 23.1862 20.2273 23.3738 20.0398C23.5613 19.8523 23.6667 19.5979 23.6667 19.3327C23.6667 19.0675 23.5613 18.8131 23.3738 18.6256C23.1862 18.438 22.9319 18.3327 22.6667 18.3327H14Z" fill="black" />
                                            <g opacity="0.3">
                                                <path d="M13.333 5.58941C13.3923 5.59168 13.4698 5.59395 13.5655 5.59622C13.6613 5.59849 13.757 5.59963 13.8527 5.59963C13.9622 5.59963 14.0682 5.59849 14.1707 5.59622C14.2733 5.59395 14.3463 5.59282 14.3896 5.59282C14.6722 5.59282 14.8831 5.64277 15.0222 5.74267C15.1635 5.84257 15.2342 5.97085 15.2342 6.12751C15.2342 6.20698 15.2102 6.28758 15.1624 6.36932C15.1145 6.45106 15.0404 6.52371 14.9401 6.58728C14.8398 6.65086 14.7099 6.6974 14.5503 6.72692V6.73373C14.7646 6.74962 14.9344 6.78822 15.0598 6.84952C15.1851 6.91083 15.2752 6.98462 15.3299 7.07089C15.3846 7.15717 15.412 7.24686 15.412 7.33994C15.412 7.48298 15.3744 7.60332 15.2991 7.70095C15.2239 7.79858 15.1156 7.8735 14.9743 7.92573C14.833 7.97568 14.6643 8.00065 14.4682 8.00065C14.4135 8.00065 14.3349 7.99952 14.2323 7.99725C14.1297 7.9927 14.0055 7.99043 13.8596 7.99043C13.7593 7.99043 13.6613 7.99157 13.5655 7.99384C13.4698 7.99384 13.3923 7.99611 13.333 8.00065V7.93254C13.406 7.928 13.4607 7.91891 13.4971 7.90529C13.5336 7.89167 13.5575 7.86442 13.5689 7.82355C13.5826 7.78269 13.5895 7.72138 13.5895 7.63965V5.95042C13.5895 5.86641 13.5826 5.80511 13.5689 5.76651C13.5575 5.72564 13.5325 5.69839 13.4937 5.68477C13.4572 5.66888 13.4037 5.6598 13.333 5.65753V5.58941ZM14.3451 5.65753C14.2562 5.65753 14.1981 5.67683 14.1707 5.71542C14.1457 5.75402 14.1331 5.83235 14.1331 5.95042V7.63965C14.1331 7.71911 14.1388 7.77928 14.1502 7.82015C14.1639 7.86102 14.1867 7.88826 14.2186 7.90189C14.2528 7.91551 14.303 7.92232 14.3691 7.92232C14.5332 7.92232 14.6529 7.87123 14.7281 7.76906C14.8056 7.66462 14.8444 7.51704 14.8444 7.32632C14.8444 7.1515 14.7999 7.0164 14.711 6.92104C14.6244 6.82568 14.4796 6.778 14.2767 6.778H13.9861C13.9861 6.778 13.9861 6.76892 13.9861 6.75076C13.9861 6.73032 13.9861 6.72011 13.9861 6.72011H14.2802C14.3873 6.72011 14.4694 6.69513 14.5264 6.64518C14.5833 6.59296 14.6232 6.52485 14.646 6.44084C14.6688 6.35456 14.6802 6.26261 14.6802 6.16498C14.6802 5.99696 14.654 5.87095 14.6016 5.78694C14.5492 5.70067 14.4637 5.65753 14.3451 5.65753Z" fill="white" />
                                                <path d="M16.034 5.36123C16.1298 5.36123 16.205 5.38507 16.2597 5.43275C16.3167 5.47816 16.3452 5.54173 16.3452 5.62347C16.3452 5.70521 16.3167 5.76991 16.2597 5.81759C16.205 5.863 16.1298 5.88571 16.034 5.88571C15.9383 5.88571 15.8619 5.863 15.8049 5.81759C15.7502 5.76991 15.7229 5.70521 15.7229 5.62347C15.7229 5.54173 15.7502 5.47816 15.8049 5.43275C15.8619 5.38507 15.9383 5.36123 16.034 5.36123ZM16.3007 6.20244V7.68392C16.3007 7.77928 16.3167 7.84399 16.3486 7.87805C16.3828 7.9121 16.4398 7.92913 16.5196 7.92913V8.00065C16.4785 7.99838 16.4147 7.99611 16.3281 7.99384C16.2415 7.9893 16.1537 7.98703 16.0648 7.98703C15.9759 7.98703 15.8858 7.9893 15.7947 7.99384C15.7035 7.99611 15.6351 7.99838 15.5895 8.00065V7.92913C15.6693 7.92913 15.7251 7.9121 15.757 7.87805C15.7912 7.84399 15.8083 7.77928 15.8083 7.68392V6.61112C15.8083 6.50895 15.7924 6.43403 15.7605 6.38635C15.7308 6.3364 15.6738 6.31142 15.5895 6.31142V6.2399C15.6624 6.24671 15.7331 6.25012 15.8015 6.25012C15.8972 6.25012 15.9861 6.24671 16.0682 6.2399C16.1526 6.23082 16.2301 6.21833 16.3007 6.20244Z" fill="white" />
                                                <path d="M17.3656 5.33398V7.68392C17.3656 7.77928 17.3816 7.84399 17.4135 7.87805C17.4477 7.9121 17.5047 7.92913 17.5844 7.92913V8.00065C17.5411 7.99838 17.4762 7.99611 17.3895 7.99384C17.3029 7.9893 17.2152 7.98703 17.1263 7.98703C17.0373 7.98703 16.9473 7.9893 16.8561 7.99384C16.7672 7.99611 16.7 7.99838 16.6544 8.00065V7.92913C16.7342 7.92913 16.79 7.9121 16.8219 7.87805C16.8561 7.84399 16.8732 7.77928 16.8732 7.68392V5.74267C16.8732 5.6405 16.8573 5.56557 16.8254 5.51789C16.7957 5.46794 16.7387 5.44297 16.6544 5.44297V5.37145C16.7273 5.37826 16.798 5.38166 16.8664 5.38166C16.9598 5.38166 17.0487 5.37826 17.1331 5.37145C17.2174 5.36237 17.2949 5.34988 17.3656 5.33398Z" fill="white" />
                                                <path d="M18.4475 5.33398V7.68392C18.4475 7.77928 18.4635 7.84399 18.4954 7.87805C18.5296 7.9121 18.5866 7.92913 18.6663 7.92913V8.00065C18.623 7.99838 18.5581 7.99611 18.4714 7.99384C18.3848 7.9893 18.2971 7.98703 18.2082 7.98703C18.1192 7.98703 18.0292 7.9893 17.938 7.99384C17.8491 7.99611 17.7819 7.99838 17.7363 8.00065V7.92913C17.8161 7.92913 17.8719 7.9121 17.9038 7.87805C17.938 7.84399 17.9551 7.77928 17.9551 7.68392V5.74267C17.9551 5.6405 17.9392 5.56557 17.9072 5.51789C17.8776 5.46794 17.8206 5.44297 17.7363 5.44297V5.37145C17.8092 5.37826 17.8799 5.38166 17.9483 5.38166C18.0417 5.38166 18.1306 5.37826 18.215 5.37145C18.2993 5.36237 18.3768 5.34988 18.4475 5.33398Z" fill="white" />
                                            </g>
                                        </svg>
                                    </span>
                                </div>
                                <div class="fund_raisers_grid_item_prograssbar_wrapper  mt-2">
                                      <?php 
                                            $Q_pay="SELECT SUM(`donated_amount`) as `total_donation` FROM `donations` WHERE `fundraiser_id`='".$row['id']."'";
                                            $pay_run=mysqli_query($conn,$Q_pay);
                                           $row_pay=mysqli_fetch_assoc($pay_run);
                                                 $row_pay['total_donation'];
                                                $prograss=0;
                                          $remaining=$rows['target_amount'];
                                                if($row_pay['total_donation']>=$row['target_amount']){
                                                    $prograss=100;
                                                }else{
                                                  $remaining = ($row['target_amount']-$row_pay['total_donation']);
                                                  $prograss = floor((($row_pay['total_donation']/$row['target_amount'])*100));
                                                }
                                            
                                            
                                            ?>
                                    
                                    <div class="progress fund_raisers_grid_item_prograssbar_outer">
                                        <div class="progress-bar fund_raisers_grid_item_prograssbar_inner " role="progressbar" style="width: <?php echo $prograss; ?>%" aria-valuenow="<?php echo $prograss; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-6">
                                            <span class="fund_raisers_grid_item_goal">Goal: $<?php echo number_format($row['target_amount']); ?></span>
                                        </div>
                                        <div class="col-6 text-end">
                                              <?php if($prograss==100){
                                                 ?>
                                                 <span class="fund_raisers_grid_item_remaining">Completed</span>
                                                 
                                                 <?php
                                                 }else{
                                                 ?>
                                                 <span class="fund_raisers_grid_item_remaining">Remaining: $<?php echo number_format($remaining); ?></span>
                                                 <?php
                                                 } ?>
                                        </div>
                                    </div>
                                </div>
                                <ul class="fund_raisers_grid_item_tags_wrapper">
                                    <!--<li>-->
                                    <!--    <svg width="13" height="15" viewBox="0 0 13 15" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                    <!--        <path d="M3.80014 1.24979L2.39183 5.29989C1.93188 6.62222 1.76367 8.02846 1.89877 9.42197C2.03387 10.8155 2.46906 12.1632 3.17446 13.3726L3.52137 13.9673L2.33195 14.6611L1.98503 14.0664C1.17943 12.6852 0.682433 11.146 0.528206 9.55457C0.373978 7.9631 0.566175 6.35711 1.09159 4.84698L2.4999 0.796875L3.80014 1.24979ZM9.61924 1.24979L11.0282 5.29989C11.4881 6.62227 11.6562 8.02853 11.521 9.42204C11.3857 10.8155 10.9504 12.1633 10.2449 13.3726L9.89801 13.9673L11.0874 14.6611L11.4343 14.0664C12.2401 12.6853 12.7372 11.1461 12.8915 9.55465C13.0459 7.96318 12.8538 6.35716 12.3285 4.84698L10.9195 0.796875L9.61924 1.24979ZM7.39801 14.0636V10.5628L9.60547 8.35537L8.63218 7.38207L6.70969 9.30456L4.7872 7.38207L3.81391 8.35537L6.02137 10.5628V14.0636H7.39801Z" fill="white" />-->
                                    <!--        <path fill-rule="evenodd" clip-rule="evenodd" d="M6.45748 1.67383C5.32174 1.67383 4.73942 3.03533 5.5248 3.8565L5.99561 4.34866L4.61621 5.79138L5.36235 6.50518L6.71009 5.0948L8.05783 6.5038L8.80398 5.7907L7.42457 4.34797L7.89539 3.85582C8.68008 3.03465 8.09913 1.67383 6.96271 1.67383H6.45748ZM7.14924 3.14271L6.71009 3.60182L6.27094 3.14271C6.23608 3.10621 6.21268 3.06028 6.20365 3.01062C6.19462 2.96096 6.20035 2.90974 6.22012 2.8633C6.2399 2.81686 6.27286 2.77723 6.31493 2.74933C6.35699 2.72143 6.40631 2.70647 6.45679 2.70631H6.96271C7.18986 2.70631 7.30687 2.97889 7.14924 3.14271Z" fill="white" />-->
                                    <!--    </svg>-->
                                    <!--    <span>Cancer</span>-->
                                    <!--</li>-->
                                    <!--<li>-->
                                    <!--    <svg width="15" height="10" viewBox="0 0 15 10" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                    <!--        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.17285 7.62296V8.99961C3.17285 9.18216 3.24537 9.35724 3.37446 9.48633C3.50354 9.61541 3.67862 9.68793 3.86118 9.68793H14.186C14.3686 9.68793 14.5437 9.61541 14.6728 9.48633C14.8018 9.35724 14.8744 9.18216 14.8744 8.99961V3.49301C14.8744 3.31046 14.8018 3.13538 14.6728 3.00629C14.5437 2.87721 14.3686 2.80469 14.186 2.80469H13.3291V4.06742C13.4235 4.20798 13.5511 4.32316 13.7005 4.4028C13.85 4.48245 14.0167 4.52411 14.186 4.52412V7.96712C13.9132 7.96867 13.6521 8.07813 13.4597 8.27159C13.2674 8.46505 13.1594 8.72678 13.1594 8.99961H4.89194C4.8885 8.72828 4.7784 8.46922 4.58544 8.27845C4.39248 8.08768 4.13218 7.98054 3.86083 7.9802V7.62296H3.17285Z" fill="white" />-->
                                    <!--        <path d="M8.16638 3.49188C8.16638 3.85699 8.02134 4.20715 7.76317 4.46532C7.505 4.72349 7.15484 4.86853 6.78973 4.86853C6.42462 4.86853 6.07447 4.72349 5.8163 4.46532C5.55813 4.20715 5.41309 3.85699 5.41309 3.49188C5.41309 3.12677 5.55813 2.77662 5.8163 2.51845C6.07447 2.26027 6.42462 2.11523 6.78973 2.11523C7.15484 2.11523 7.505 2.26027 7.76317 2.51845C8.02134 2.77662 8.16638 3.12677 8.16638 3.49188Z" fill="white" />-->
                                    <!--        <path fill-rule="evenodd" clip-rule="evenodd" d="M1.62778 0.0507812C1.44522 0.0507812 1.27014 0.123301 1.14106 0.252387C1.01197 0.381473 0.939453 0.556551 0.939453 0.739106V6.2457C0.939453 6.42826 1.01197 6.60333 1.14106 6.73242C1.27014 6.8615 1.44522 6.93402 1.62778 6.93402H11.9526C12.1352 6.93402 12.3103 6.8615 12.4394 6.73242C12.5684 6.60333 12.641 6.42826 12.641 6.2457V0.739106C12.641 0.556551 12.5684 0.381473 12.4394 0.252387C12.3103 0.123301 12.1352 0.0507812 11.9526 0.0507812H1.62778ZM2.65958 0.739106H10.9205C10.9209 1.01264 11.0298 1.27485 11.2233 1.46817C11.4168 1.66149 11.6791 1.77012 11.9526 1.77022V5.21321C11.6798 5.21476 11.4187 5.32422 11.2263 5.51768C11.034 5.71114 10.926 5.97288 10.926 6.2457H2.65889C2.65545 5.97438 2.54534 5.71532 2.35238 5.52454C2.15942 5.33377 1.89912 5.22663 1.62778 5.22629V1.77159C1.90149 1.77141 2.16393 1.66255 2.35741 1.46894C2.55089 1.27533 2.65958 1.01282 2.65958 0.739106Z" fill="white" />-->
                                    <!--    </svg>-->
                                    <!--    <span>Utilities</span>-->
                                    <!--</li>-->
                                    <!--<li>-->
                                    <!--    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                    <!--        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.7019 5.80408C10.7019 6.5343 10.4118 7.23461 9.89548 7.75095C9.37914 8.2673 8.67883 8.55737 7.94861 8.55737C7.21839 8.55737 6.51808 8.2673 6.00173 7.75095C5.48539 7.23461 5.19531 6.5343 5.19531 5.80408C5.19531 5.07386 5.48539 4.37355 6.00173 3.8572C6.51808 3.34086 7.21839 3.05078 7.94861 3.05078C8.67883 3.05078 9.37914 3.34086 9.89548 3.8572C10.4118 4.37355 10.7019 5.07386 10.7019 5.80408ZM9.32526 5.80408C9.32526 6.16919 9.18022 6.51934 8.92205 6.77752C8.66387 7.03569 8.31372 7.18073 7.94861 7.18073C7.5835 7.18073 7.23334 7.03569 6.97517 6.77752C6.717 6.51934 6.57196 6.16919 6.57196 5.80408C6.57196 5.43897 6.717 5.08881 6.97517 4.83064C7.23334 4.57247 7.5835 4.42743 7.94861 4.42743C8.31372 4.42743 8.66387 4.57247 8.92205 4.83064C9.18022 5.08881 9.32526 5.43897 9.32526 5.80408Z" fill="white" />-->
                                    <!--        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.94852 0.296875C3.76695 0.296875 0.376953 3.68687 0.376953 7.86844C0.376953 12.05 3.76695 15.44 7.94852 15.44C12.1301 15.44 15.5201 12.05 15.5201 7.86844C15.5201 3.68687 12.1301 0.296875 7.94852 0.296875ZM1.7536 7.86844C1.7536 9.30704 2.24438 10.6314 3.06692 11.6831C3.64473 10.9247 4.38999 10.31 5.24453 9.88711C6.09908 9.4642 7.03979 9.24447 7.99326 9.24509C8.93446 9.24399 9.86348 9.45785 10.7095 9.87035C11.5555 10.2828 12.2961 10.8831 12.8749 11.6253C13.4713 10.8431 13.8728 9.93012 14.0463 8.96191C14.2198 7.99369 14.1603 6.99808 13.8726 6.05745C13.5849 5.11682 13.0774 4.25821 12.392 3.55267C11.7066 2.84713 10.8631 2.31495 9.93116 2.00014C8.99926 1.68533 8.00579 1.59696 7.03295 1.74234C6.06012 1.88771 5.13588 2.26265 4.33672 2.83614C3.53756 3.40963 2.88645 4.16517 2.43727 5.04025C1.98808 5.91534 1.75373 6.8848 1.7536 7.86844ZM7.94852 14.0634C6.52638 14.0657 5.14714 13.5764 4.04434 12.6785C4.48818 12.0429 5.07903 11.5239 5.76658 11.1658C6.45414 10.8077 7.21804 10.6211 7.99326 10.6217C8.7588 10.6211 9.51345 10.8031 10.1945 11.1527C10.8756 11.5022 11.4634 12.0093 11.9091 12.6316C10.7978 13.5588 9.39582 14.0656 7.94852 14.0634Z" fill="white" />-->
                                    <!--    </svg>-->
                                    <!--    <span>Job</span>-->
                                    <!--</li>-->
                                    <li class="mb-2">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7.92446 2.10156H9.98943V6.23151H13.7752V8.29648H9.98943V15.868H7.92446V8.29648H4.13867V6.23151H7.92446V2.10156Z" fill="white" />
                                        </svg>
                                        <span><?php echo $row['religion'] ?></span>
                                    </li>
                                    <li class="mb-2">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1133_823)">
                                                <path d="M8.82239 1.82617L0.5625 5.68079L2.76514 6.67198V8.54422C2.10435 8.76448 1.66382 9.42527 1.66382 10.0861C1.66382 10.7469 2.10435 11.4076 2.76514 11.6279V11.738L1.77395 14.0508C1.44356 15.042 1.66382 16.1433 3.3158 16.1433C4.96778 16.1433 5.18804 15.042 4.85764 14.0508L3.86646 11.738C4.52725 11.4076 4.96778 10.857 4.96778 10.0861C4.96778 9.31514 4.52725 8.76448 3.86646 8.54422V7.22264L8.82239 9.53541L17.0823 5.68079L8.82239 1.82617ZM13.6682 8.98475L8.71226 11.1874L6.0691 9.97593V10.0861C6.0691 10.857 5.7387 11.5178 5.18804 12.0684L5.84883 13.6103V13.7204C5.95896 14.1609 6.0691 14.6015 5.95896 15.042C6.72989 15.3724 7.61094 15.5927 8.71226 15.5927C12.3466 15.5927 13.6682 13.39 13.6682 12.2887V8.98475Z" fill="white" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1133_823">
                                                    <rect width="16.5198" height="16.5198" fill="white" transform="translate(0.5625 0.724609)" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                        <span><?php echo $row['university']; ?></span>
                                    </li>
                                    <li class="mb-2">
                                        <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M14.5818 12.2294C14.581 12.2624 14.5777 12.2953 14.5722 12.3278C14.5867 12.4025 14.5845 12.4795 14.5658 12.5533C14.547 12.6271 14.5122 12.6958 14.4638 12.7546C14.4154 12.8133 14.3546 12.8606 14.2857 12.8931C14.2169 12.9256 14.1417 12.9424 14.0656 12.9425H4.42902C4.31603 12.9425 4.20415 12.9647 4.09976 13.008C3.99537 13.0512 3.90052 13.1146 3.82063 13.1945C3.74073 13.2744 3.67735 13.3692 3.63411 13.4736C3.59087 13.578 3.56862 13.6899 3.56862 13.8029C3.56862 13.9159 3.59087 14.0277 3.63411 14.1321C3.67735 14.2365 3.74073 14.3314 3.82063 14.4113C3.90052 14.4912 3.99537 14.5545 4.09976 14.5978C4.20415 14.641 4.31603 14.6633 4.42902 14.6633H14.0656C14.2025 14.6633 14.3338 14.7177 14.4306 14.8145C14.5274 14.9113 14.5818 15.0426 14.5818 15.1795C14.5818 15.3164 14.5274 15.4477 14.4306 15.5446C14.3338 15.6414 14.2025 15.6958 14.0656 15.6958H4.42902C3.927 15.6958 3.44553 15.4963 3.09055 15.1413C2.73556 14.7864 2.53613 14.3049 2.53613 13.8029V4.16633C2.53613 3.6643 2.73556 3.18284 3.09055 2.82785C3.44553 2.47287 3.927 2.27344 4.42902 2.27344H13.6526C14.1661 2.27344 14.5818 2.68919 14.5818 3.20268V12.2294ZM6.494 5.02674C6.35708 5.02674 6.22577 5.08112 6.12896 5.17794C6.03214 5.27475 5.97775 5.40606 5.97775 5.54298C5.97775 5.67989 6.03214 5.8112 6.12896 5.90802C6.22577 6.00483 6.35708 6.05922 6.494 6.05922H10.6239C10.7609 6.05922 10.8922 6.00483 10.989 5.90802C11.0858 5.8112 11.1402 5.67989 11.1402 5.54298C11.1402 5.40606 11.0858 5.27475 10.989 5.17794C10.8922 5.08112 10.7609 5.02674 10.6239 5.02674H6.494Z" fill="white" />
                                        </svg>
                                        <span><?php echo $row['interest']; ?></span>
                                    </li>
                                </ul>
                                <div class="fund_raisers_grid_item_donate_btn_wrapper">
                                    <a href="Fundraisers-Profile-Page.php?id=<?php echo $row['id']; ?>" class="fund_raisers_grid_item_donate_btn">Donate</a>
                                </div>

                            </div>
                        </div>
                    </div>
                        <?php
                    }
                    ?>
                    
                  
                </div>

            </div>
    </section>
<!-- Load Facebook SDK for JavaScript -->
<!--<div id="fb-root"></div>-->
<!--<script>(function(d, s, id) {-->
<!--var js, fjs = d.getElementsByTagName(s)[0];-->
<!--if (d.getElementById(id)) return;-->
<!--js = d.createElement(s); js.id = id;-->
<!--js.src = "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.0";-->
<!--fjs.parentNode.insertBefore(js, fjs);-->
<!--}(document, 'script', 'facebook-jssdk'));</script>-->

<!-- Your share button code -->
<!--<div class="fb-share-button" -->
<!--data-href="https://evergracefinancial.com/Fundraisers-Profile-Page.php?id=<?php echo $_GET['id'] ?>" -->
<!--data-layout="button_count">-->
<!--</div>-->
    <?php include('inc/footer.php'); ?>
    <?php include('inc/footer_links.php'); ?>

    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 966px;">
            <div class="modal-content">

                <div class="modal-body ">
                    <div class="modal_content_wrapper">
                        <div class="modal_header">
                            <h4 class="modal_title">Write a message to  <?php
                                    $SQL="SELECT * FROM Users where id='".$rows['user_id']."'";
                                    $resql=mysqli_query($conn,$SQL);
                                    $user=mysqli_fetch_assoc($resql);
                                    echo $user['fname']." ".$user['lname'];
                                    ?></h4>
                        </div>
                        <?php /*
                        <div class="doantionamount">
                            <div class="row ">
                                <div class="col-xxl-2">
                                    <?php
                                        if($rows['cover_photo']){
                                            ?>
                                                  <img src="<?php echo $row['cover_photo']; ?>" alt="" srcset="<?php echo $rows['cover_photo']; ?>"  class="d-block donate_page_img " style="height: 100%; object-fit: cover;">
                                            <?php
                                        }else{
                                            ?>
                                                  <img src="./assets/images/dummy_girl.png" alt="" srcset="./assets/images/dummy_girl.png" class="d-block donate_page_img " style="height: 100%; object-fit: cover;">
                                            <?php
                                        }
                                        ?>
                                    <?php
                               
                                    
                                    ?>
                                  
                                </div>

                                <div class="col-xxl-10 d-flex align-items-center ">
                                    <div class="donationpara">
                                        <p class="Choose_donate_modal1">Choose your donation amount for</p>
                                        <p class="Choose_donate__modal"><?php echo $rows['fundraiser_title']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        */
                        ?>
                        <!--<div class="Test_donation">-->
                        <!--    <div class="row ">-->
                        <!--        <div class="col-xxl-12">-->
                        <!--            <p class="testdonate_para">Test donation</p>-->

                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="info_donate">
                            <div class="row ">
                                <div class="col-xxl-12">
                                    <div class="d-flex align-items-center gap-2">

                                        <svg class="svginfo" width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g id="profile 1">
                                                <g id="Group">
                                                    <path id="Vector" fill-rule="evenodd" clip-rule="evenodd" d="M12 13C8.13401 13 5 16.134 5 20V22C5 22.5523 4.55228 23 4 23C3.44772 23 3 22.5523 3 22V20C3 15.0294 7.02944 11 12 11C16.9706 11 21 15.0294 21 20V22C21 22.5523 20.5523 23 20 23C19.4477 23 19 22.5523 19 22V20C19 16.134 15.866 13 12 13Z" fill="black" />
                                                    <path id="Vector_2" fill-rule="evenodd" clip-rule="evenodd" d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11ZM12 13C15.3137 13 18 10.3137 18 7C18 3.68629 15.3137 1 12 1C8.68629 1 6 3.68629 6 7C6 10.3137 8.68629 13 12 13Z" fill="black" />
                                                </g>
                                            </g>
                                        </svg>
                                        <div>
                                            <span class="donate_name">  
                                                <?php
                                                    $SQL="SELECT * FROM Users where id='".$rows['user_id']."'";
                                                    $resql=mysqli_query($conn,$SQL);
                                                    $user=mysqli_fetch_assoc($resql);
                                                    echo $user['fname']." ".$user['lname'];
                                                ?>
                                            </span>
                                            <p class="donate_organizer_para" style="margin:0px;">Organiser</p> 
                                        </div>
                                       

                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="modal_contact_us_form">
                              <?php
                                    if($rows['user_id'] == $_SESSION['user']['id']){
                                       ?>
                                       
                                         <p class="text-danger" id="msg_error_text" >You can not send any query to yourself!</p>
                                       <?php
                                        
                                    }
                                    
                                    ?>
                            <form action="">
                                <div class="row">
                                    
                                    <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 mb-3">
                                        <input type="text" class="form-control" name="fname" id="f_name"  placeholder="First Name" required>
                                    </div>
                                    <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 mb-3">
                                        <input type="text" class="form-control" name="lname" id="l_name"  placeholder="Last Name" required>
                                    </div>
                                    <div class="col-xxl-12 mb-3">
                                        <input type="text" class="form-control" name="email" id="E_mail"  placeholder="Your Email (optional)">
                                    </div>
                                    <div class="col-xxl-12 mb-3">
                                        <textarea class="form-control" name="comment" id="co_mment"   placeholder="Leave a comment..." rows="4" required></textarea>
                                    </div>
                                    <?php
                                    if($rows['user_id'] != $_SESSION['user']['id']){
                                       ?>
                                       
                                        <div class="col-xxl-12">
                                            <p id="submission_msg_box"></p>
                                        <input type="submit" id="send_contact_msg_to_donee_user" class="btn w-100 button_send_messages Sent_message_btn" value="Send message">
                                    </div>
                                       <?php
                                        
                                    }
                                    
                                    ?>
                                   
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    
       <div class="modal fade" id="Emoji_selector_modal" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-body ">
                    <div class="modal_content_wrapper">
                        <div class="modal_header">
                            <h4 class="modal_title">Please Pick One</h4>
                        </div>
                        <div class="doantionamount">
                            <div class="row ">
                                <p class="col-12" id="reaction_authentication_msg">
                                    
                                </p>
                               <div class="col-2 mt-2">
                                   <div class="emoji_wrapper" data-emojie="assets/images/broken-heart.svg" data-emoji_name="broken heart" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">
                                       <img src='assets/images/broken-heart.svg'>
                                   </div>
                                </div>
                                <div  class="col-2 mt-2">
                                    <div class="emoji_wrapper" data-emojie="assets/images/flowers.svg" data-emoji_name="flowers" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">
                                        <img src='assets/images/flowers.svg'>
                                    </div>
                                </div>
                                <div class="col-2 mt-2">
                                    <div class="emoji_wrapper"
                                         data-emojie="assets/images/flexed-biceps.svg"
                                         data-emoji_name="flexed biceps"
                                         data-fundraise_id="<?php echo $_GET['id']; ?>"
                                         data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">
                                         
                                        <img src="assets/images/flexed-biceps.svg">
                                    </div>
                                </div>
                                  <!--<div  class="col-2 mt-2">-->
                                  <!--  <div class="emoji_wrapper" data-emojie="assets/images/cry.svg" data-emoji_name="cry face" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">-->
                                  <!--       <img src='assets/images/cry.svg'>-->
                                  <!--  </div>-->
                                  <!--</div>-->
                                  <!--<div  class="col-2 mt-2">-->
                                  <!--  <div class="emoji_wrapper" data-emojie="assets/images/feel-bad.svg" data-emoji_name="feel sad" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">-->
                                  <!--      <img src='assets/images/feel-bad.svg'>-->
                                  <!--  </div>-->
                                  <!--</div>-->
                                  <!--<div  class="col-2 mt-2">-->
                                  <!--   <div class="emoji_wrapper" data-emojie="assets/images/feeling.svg" data-emoji_name="feeling" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">-->
                                  <!--         <img src='assets/images/feeling.svg'>-->
                     
                                  <!--      </div>-->
                                  <!--</div>-->
                                <!--<div  class="col-2 mt-2">-->
                                <!--    <div class="emoji_wrapper" data-emojie="assets/images/haha.svg" data-emoji_name="haha" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">-->
                                <!--        <img src='assets/images/haha.svg'>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <!--<div  class="col-2 mt-2">-->
                                <!--    <div class="emoji_wrapper" data-emojie="assets/images/hearts.svg" data-emoji_name="heart" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">-->
                                <!--        <img src='assets/images/hearts.svg'>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <!--<div  class="col-2 mt-2">-->
                                <!--    <div class="emoji_wrapper" data-emojie="assets/images/kiss-love.svg" data-emoji_name="kiss love" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">-->
                                <!--        <img src='assets/images/kiss-love.svg'>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <!--<div  class="col-2 mt-2">-->
                                <!--    <div class="emoji_wrapper" data-emojie="assets/images/love.svg" data-emoji_name="love" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">-->
                                <!--        <img src='assets/images/love.svg'>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <!--<div  class="col-2 mt-2">-->
                                <!--    <div class="emoji_wrapper" data-emojie="assets/images/haha.svg" data-emoji_name="love" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">-->
                                <!--        <img src='assets/images/haha.svg'>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <!--<div  class="col-2 mt-2">-->
                                <!--    <div class="emoji_wrapper" data-emojie="assets/images/neutral.svg" data-emoji_name="neutral" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">-->
                                <!--        <img src='assets/images/neutral.svg'>-->
                                <!--    </div>-->
                                <!--</div> -->
                                <div  class="col-2 mt-2">
                                    <div class="emoji_wrapper" data-emojie="assets/images/sad.svg" data-emoji_name="sad" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">
                                        <img src='assets/images/sad.svg'>
                                    </div>
                                </div> 
                                <!--<div  class="col-2 mt-2">-->
                                <!--    <div class="emoji_wrapper" data-emojie="assets/images/thumb-down.svg" data-emoji_name="thumb down" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">-->
                                <!--        <img src='assets/images/thumb-down.svg'>-->
                                <!--    </div>-->
                                <!--</div> -->
                                <!--<div  class="col-2 mt-2">-->
                                <!--    <div class="emoji_wrapper" data-emojie="assets/images/thumb-up.svg" data-emoji_name="thumb up" data-fundraise_id="<?php echo $_GET['id']; ?>" data-reactant_user_id="<?php echo $_SESSION['user']['id']; ?>">-->
                                <!--        <img src='assets/images/thumb-up.svg'>-->
                                <!--    </div>-->
                                <!--</div> -->
                                 
                                
                            </div>
                        </div>
               
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
<style>
    .emoji_wrapper{
        cursor: pointer;
    }
</style>
<script>

    
function setPercentage(v){

  $('#mask span').html(v+'%');
   var perct = v*3.6;
   if(v >= 50){
     $('#right-block').css('background','#219D80'); 
     perct = perct - 180;
   }else{
       $('#right-block').css('background','#F4F2EC'); 
   }
   $('#right-block').css('transform','rotate('+perct+'deg)'); 
   
}


setPercentage(0);



    $(document).ready(function(){
          $('#reaction_authentication_msg').hide();
        $("#react_button").on('click',function(e){
            e.preventDefault();
            $('#Emoji_selector_modal').modal('show');
        })
        $('.emoji_wrapper').on('click',function(e){
            e.preventDefault();
            alert("emojie_img");
            $(this).css('border','2px solid black');
             var emojie_img = $(this).data('emojie');
                    var emoji_name = $(this).data('emoji_name');
                    var fundraise_id = $(this).data('fundraise_id');
                    var reactant_user_id = $(this).data('reactant_user_id');
                    var type="user_reaction";
            if(reactant_user_id){
                   
                    $.ajax({
                        url:"inc/functions.php",
                        method:"post",
                        data:{
                            emojie_img:emojie_img,
                            emoji_name:emoji_name,
                            fundraise_id:fundraise_id,
                            reactant_user_id:reactant_user_id,
                            type:type,
                        },
                        success:function(data){
                            console.log(data);
                            if(data==1){
                                $('#reaction_authentication_msg').html('Please Wait...');
                                $('#reaction_authentication_msg').show();
                              setTimeout(function(){
                                  window.location="";
                              },2000);
                            }
                        }
                        
                    })
            }else{
                $('#reaction_authentication_msg').html('In order to proceed please <a href="signin.php" target="_blank">login</a>');
                $('#reaction_authentication_msg').css('color','red');
                $('#reaction_authentication_msg').show();
                
            }
          
       
            
        })
    })
    $('#send_contact_msg_to_donee_user').on('click',function(e){
        e.preventDefault();
             $('#submission_msg_box').hide();
            var f_name = $('#f_name').val();
            var l_name = $('#l_name').val();
            var E_mail = $('#E_mail').val();
            var co_mment = $('#co_mment').val();

            // Flag to check if any field is empty
            var allFilled = true;

            // Check for empty fields and add red border
            if (f_name === "") {
                $('#f_name').css('border', '2px solid red');
                allFilled = false; // If any field is empty, set this flag to false
            } else {
                $('#f_name').css('border', '');
                    var allFilled = true;
            }

            if (l_name === "") {
                $('#l_name').css('border', '2px solid red');
                allFilled = false;
            } else {
                $('#l_name').css('border', '');
                    var allFilled = true;
            }

            if (E_mail === "") {
                // $('#E_mail').css('border', '2px solid red');
                // allFilled = false;
            } else {
                // $('#E_mail').css('border', '');
                    // var allFilled = true;
            }

            if (co_mment === "") {
                $('#co_mment').css('border', '2px solid red');
                allFilled = false;
            } else {
                $('#co_mment').css('border', '');
                    var allFilled = true;
            }

            // If all fields are filled, show the alert
            if (allFilled) {
                var type="contact_form_subbmission_form";
                $.ajax({
                    url:"inc/functions.php",
                    method:"post",
                    data:{
                        type:type,
                        f_name:f_name,
                        l_name:l_name,
                        E_mail:E_mail,
                        co_mment:co_mment,
                        fundraise_id:<?php echo $_GET['id']; ?>,
                        fundraise_user_id:<?php echo $rows['user_id']; ?>,
                    },
                    success:function(data){
                        if(data == 1){
                               $('#submission_msg_box').html("Thank you for contacting! kindly check email for further response.");
                             $('#submission_msg_box').css("color","green");
                            $('#submission_msg_box').show("slow");
                             $('#f_name').val('');
                            $('#l_name').val('');
                            $('#E_mail').val('');
                            $('#co_mment').val('');
                        }else{
                              $('#submission_msg_box').html("Server Error please try again letter!");
                             $('#submission_msg_box').css("color","red");
                            $('#submission_msg_box').show("slow");
                             $('#f_name').val('');
                            $('#l_name').val('');
                            $('#E_mail').val('');
                            $('#co_mment').val('');
                        }
                        setTimeout(function(){
                            $('#submission_msg_box').hide("slow");
                        },4000)
                    }
                })
            }
    })
</script>




<!-- share Modal add data-bs-backdrop="static" to make it static -->
<div class="modal fade" id="sharemodal" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:600px;">
        <div class="modal-content quick_share_modal">
            <div class="modal-header">
                <h5 class="modal-title quickshare_para" id="staticBackdropLabel">Quick share</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body modal_body2">
                <div class="row  d-flex align-items-center social_share_iconall1">
                    <div class="col-xxl-9 " style="border-right:1px solid  #E5E1D7">
                        <p class="Your_unique">Your unique link</p>
                        <a href="#" class="anchor_link"><?php echo "https://evergracefinancial.com/Fundraisers-Profile-Page.php?id=".$_GET['id']; ?></a>
                    </div>
                    <div class="col-xxl-3  ">
                        <button class="copy_link_btn" onclick="copyLink()">
                            <i class="fa-solid fa-copy"></i> <span class="link_anchr_span">Copy link</span>
                        </button>

                        <!-- Text to be copied (you can hide this in real use) -->
                        <input type="text" value="<?php echo "https://evergracefinancial.com/Fundraisers-Profile-Page.php?id=".$_GET['id']; ?>" id="linkToCopy" style="position: absolute; left: -9999px;">
                    </div>
                </div>
                <div class="social_share_icon">
                    <div class="row social_share_iconall">
                        <div class=" col-xxl-12  col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                            <p class="Reach_donor_para1">Reach more donors by sharing</p>
                            <p class="Reach_donor_para2">We’ve written tailored messages and auto-generated posters based on the fundraiser story for you to share</p>
                        </div>

                        <div class="row">
                            <div class="col-xxl-6 share_modal_all_iconss">
                                <a href="https://www.facebook.com" target="_blank" class="facebook_link">

                                    <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g id="facebook-circle" clip-path="url(#clip0_1901_4988)">
                                            <g id="Clip path group">
                                                <mask id="mask0_1901_4988" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="45" height="45">
                                                    <g id="aca">
                                                        <path id="Vector" d="M0.52832 0.456543H44.6243V44.5525H0.52832V0.456543Z" fill="white" />
                                                    </g>
                                                </mask>
                                                <g mask="url(#mask0_1901_4988)">
                                                    <g id="Group">
                                                        <g id="Clip path group_2">
                                                            <mask id="mask1_1901_4988" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="45" height="45">
                                                                <g id="acb">
                                                                    <path id="Vector_2" d="M0.527344 0.456055H44.6233V44.5521H0.527344V0.456055Z" fill="white" />
                                                                </g>
                                                            </mask>
                                                            <g mask="url(#mask1_1901_4988)">
                                                                <g id="Group_2">
                                                                    <path id="Vector_3" d="M22.5753 44.5521C34.7521 44.5521 44.6233 34.6808 44.6233 22.5041C44.6233 10.3273 34.7521 0.456055 22.5753 0.456055C10.3986 0.456055 0.527344 10.3273 0.527344 22.5041C0.527344 34.6808 10.3986 44.5521 22.5753 44.5521Z" fill="white" />
                                                                    <path id="Vector_4" d="M44.6233 22.5041C44.6233 10.328 34.7514 0.456055 22.5753 0.456055C10.3993 0.456055 0.527344 10.328 0.527344 22.5041C0.527344 33.5097 8.58956 42.6302 19.1303 44.2838V28.8796H13.532V22.5041H19.1303V17.6461C19.1303 12.1213 22.4228 9.06947 27.459 9.06947C29.8696 9.06947 32.3941 9.49941 32.3941 9.49941V14.9251H29.6123C26.8729 14.9251 26.0185 16.6246 26.0185 18.3701V22.5041H32.1332L31.1557 28.8778H26.0185V44.2838C36.5611 42.6302 44.6233 33.5097 44.6233 22.5041Z" fill="#1877F2" />
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </g>
                                                </g>
                                            </g>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_1901_4988">
                                                <rect width="44.096" height="44.096" fill="white" transform="translate(0.529297 0.457031)" />
                                            </clipPath>
                                        </defs>
                                    </svg>

                                    <span class="share_modalfb">Facebook</span>
                                </a><br><a href="https://www.facebook.com" target="_blank" class="facebook_link">

                                    <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M22.5773 44.1307C34.7541 44.1307 44.6253 34.2594 44.6253 22.0827C44.6253 9.90589 34.7541 0.034668 22.5773 0.034668C10.4005 0.034668 0.529297 9.90589 0.529297 22.0827C0.529297 34.2594 10.4005 44.1307 22.5773 44.1307Z" fill="url(#paint0_radial_1901_5021)" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M22.5767 11.0586C16.3665 11.0586 11.5527 15.6078 11.5527 21.7519C11.5527 24.9672 12.8701 27.7434 15.0161 29.6616C15.1943 29.8233 15.3027 30.0474 15.3119 30.29L15.3726 32.2504C15.3768 32.395 15.4165 32.5363 15.4882 32.6619C15.5599 32.7875 15.6614 32.8936 15.7837 32.9707C15.906 33.0479 16.0455 33.0938 16.1897 33.1043C16.334 33.1149 16.4786 33.0898 16.6109 33.0313L18.7973 32.0667C18.9825 31.9849 19.19 31.9694 19.3853 32.0226C20.3903 32.2982 21.4615 32.4452 22.5767 32.4452C28.7869 32.4452 33.6007 27.8959 33.6007 21.7519C33.6007 15.6078 28.7869 11.0586 22.5767 11.0586ZM29.1948 19.2862L25.9574 24.4234C25.8356 24.6168 25.675 24.7828 25.4858 24.911C25.2965 25.0393 25.0828 25.1268 24.858 25.1683C24.6332 25.2097 24.4023 25.2041 24.1798 25.1518C23.9572 25.0995 23.748 25.0016 23.5652 24.8643L20.9911 22.9333C20.8763 22.8465 20.7363 22.7996 20.5924 22.7996C20.4485 22.7996 20.3085 22.8465 20.1937 22.9333L16.7156 25.5735C16.2526 25.9263 15.6445 25.3714 15.9587 24.8772L19.196 19.74C19.3179 19.5466 19.4785 19.3805 19.6677 19.2523C19.8569 19.1241 20.0707 19.0365 20.2955 18.9951C20.5203 18.9536 20.7512 18.9593 20.9737 19.0116C21.1962 19.0639 21.4055 19.1618 21.5882 19.299L24.1624 21.2319C24.2776 21.3181 24.4178 21.3644 24.5617 21.3637C24.7056 21.3631 24.8453 21.3155 24.9598 21.2282L28.4378 18.5917C28.9008 18.2389 29.509 18.7938 29.1948 19.288V19.2862Z" fill="white" />
                                        <defs>
                                            <radialGradient id="paint0_radial_1901_5021" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(10.8643 44.1307) rotate(-54.8778) scale(49.7)">
                                                <stop stop-color="#0495FE" />
                                                <stop offset="0.480235" stop-color="#953BFF" />
                                                <stop offset="1" stop-color="#FF6B69" />
                                            </radialGradient>
                                        </defs>
                                    </svg>
                                    <span class="share_modalfb">Messanger</span>
                                </a>
                                <br>

                                </a><a href="https://www.facebook.com" target="_blank" class="facebook_link">

                                    <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g id="linkedin-circle" clip-path="url(#clip0_1901_4882)">
                                            <path id="Vector" d="M44.6253 22.6603C44.6253 10.4835 34.7541 0.612305 22.5773 0.612305C10.4005 0.612305 0.529297 10.4835 0.529297 22.6603C0.529297 34.8371 10.4005 44.7083 22.5773 44.7083C34.7541 44.7083 44.6253 34.8371 44.6253 22.6603Z" fill="#0077B5" />
                                            <path id="Vector_2" fill-rule="evenodd" clip-rule="evenodd" d="M10.8544 18.5871V34.7869H15.9732V18.5871H10.8544ZM13.4175 10.5341C13.0308 10.5304 12.6472 10.6031 12.2887 10.748C11.9302 10.8928 11.6037 11.107 11.3281 11.3782C11.0525 11.6494 10.833 11.9723 10.6824 12.3284C10.5317 12.6846 10.4528 13.0669 10.4502 13.4536C10.4526 13.8403 10.5313 14.2227 10.6817 14.5789C10.8321 14.9351 11.0513 15.2582 11.3268 15.5295C11.6023 15.8009 11.9286 16.0153 12.287 16.1603C12.6454 16.3054 13.029 16.3783 13.4157 16.3749C15.0509 16.3749 16.3793 15.0649 16.3793 13.4536C16.3793 11.8422 15.0509 10.5322 13.4157 10.5322L13.4175 10.5341ZM19.0765 18.6514V34.7869H24.0814V26.8055C24.0814 24.7017 24.4801 22.6623 27.0872 22.6623C29.6595 22.6623 29.6926 25.0692 29.6926 26.9396V34.785H34.703V25.9364C34.703 21.5911 33.766 18.2509 28.6894 18.2509C26.2513 18.2509 24.616 19.5884 23.9472 20.8562H23.8793V18.6514H19.0728H19.0765Z" fill="white" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_1901_4882">
                                                <rect width="44.096" height="44.096" fill="white" transform="translate(0.529297 0.612305)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <span class="share_modalfb">Linkedin</span>
                                </a><br>
                                </a><a href="https://www.facebook.com" target="_blank" class="facebook_link">


                                    <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.529297" y="0.189941" width="44.096" height="44.096" rx="22.048" fill="#E5E1D7" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12.0749 18.4095C12.2293 18.5638 12.4376 18.652 12.6559 18.6553C12.8743 18.6525 13.0829 18.5645 13.2374 18.41C13.3918 18.2556 13.4798 18.0469 13.4827 17.8285V13.4189C13.4827 13.3459 13.5117 13.2758 13.5634 13.2241C13.6151 13.1724 13.6852 13.1433 13.7583 13.1433H18.1679C18.3872 13.1433 18.5975 13.0562 18.7525 12.9012C18.9076 12.7461 18.9947 12.5358 18.9947 12.3165C18.9947 12.0973 18.9076 11.887 18.7525 11.7319C18.5975 11.5769 18.3872 11.4897 18.1679 11.4897H13.7583C13.2475 11.4926 12.7585 11.6968 12.3973 12.058C12.0362 12.4192 11.832 12.9082 11.8291 13.4189V17.8285C11.8322 18.0468 11.9204 18.2553 12.0749 18.4095ZM31.9181 18.4095C32.0725 18.5638 32.2808 18.652 32.4991 18.6553C32.7175 18.6525 32.9261 18.5645 33.0806 18.41C33.235 18.2556 33.323 18.0469 33.3259 17.8285V13.4189C33.323 12.9082 33.1188 12.4192 32.7577 12.058C32.3965 11.6968 31.9075 11.4926 31.3967 11.4897H26.9871C26.7678 11.4897 26.5575 11.5769 26.4025 11.7319C26.2474 11.887 26.1603 12.0973 26.1603 12.3165C26.1603 12.5358 26.2474 12.7461 26.4025 12.9012C26.5575 13.0562 26.7678 13.1433 26.9871 13.1433H31.3967C31.4698 13.1433 31.5399 13.1724 31.5916 13.2241C31.6433 13.2758 31.6723 13.3459 31.6723 13.4189V17.8285C31.6754 18.0468 31.7636 18.2553 31.9181 18.4095ZM31.3967 32.9865H26.9871C26.7678 32.9865 26.5575 32.8994 26.4025 32.7444C26.2474 32.5893 26.1603 32.379 26.1603 32.1597C26.1603 31.9405 26.2474 31.7302 26.4025 31.5751C26.5575 31.4201 26.7678 31.3329 26.9871 31.3329H31.3967C31.4698 31.3329 31.5399 31.3039 31.5916 31.2522C31.6433 31.2005 31.6723 31.1304 31.6723 31.0573V26.6477C31.6723 26.4285 31.7594 26.2182 31.9145 26.0631C32.0695 25.9081 32.2798 25.8209 32.4991 25.8209C32.7184 25.8209 32.9287 25.9081 33.0837 26.0631C33.2388 26.2182 33.3259 26.4285 33.3259 26.6477V31.0573C33.323 31.5681 33.1188 32.0571 32.7577 32.4183C32.3965 32.7795 31.9075 32.9837 31.3967 32.9865ZM13.7583 32.9865H18.1679C18.3872 32.9865 18.5975 32.8994 18.7525 32.7444C18.9076 32.5893 18.9947 32.379 18.9947 32.1597C18.9947 31.9405 18.9076 31.7302 18.7525 31.5751C18.5975 31.4201 18.3872 31.3329 18.1679 31.3329H13.7583C13.6852 31.3329 13.6151 31.3039 13.5634 31.2522C13.5117 31.2005 13.4827 31.1304 13.4827 31.0573V26.6477C13.4827 26.4285 13.3956 26.2182 13.2405 26.0631C13.0855 25.9081 12.8752 25.8209 12.6559 25.8209C12.4366 25.8209 12.2263 25.9081 12.0713 26.0631C11.9162 26.2182 11.8291 26.4285 11.8291 26.6477V31.0573C11.832 31.5681 12.0362 32.0571 12.3973 32.4183C12.7585 32.7795 13.2475 32.9837 13.7583 32.9865ZM19.7333 21.2129H17.7049C17.2185 21.21 16.7531 21.0148 16.4102 20.6698C16.0674 20.3249 15.8749 19.8583 15.8749 19.3719V17.3545C15.8749 16.8682 16.0674 16.4015 16.4102 16.0566C16.7531 15.7117 17.2185 15.5164 17.7049 15.5135H19.7333C20.2197 15.5164 20.6851 15.7117 21.028 16.0566C21.3709 16.4015 21.5633 16.8682 21.5633 17.3545V19.3719C21.5633 19.8583 21.3709 20.3249 21.028 20.6698C20.6851 21.0148 20.2197 21.21 19.7333 21.2129ZM17.7049 17.1671C17.6571 17.1699 17.6122 17.1909 17.5794 17.2257C17.5467 17.2606 17.5284 17.3067 17.5285 17.3545V19.3719C17.5284 19.4198 17.5467 19.4658 17.5794 19.5007C17.6122 19.5355 17.6571 19.5565 17.7049 19.5593H19.7333C19.7811 19.5565 19.826 19.5355 19.8588 19.5007C19.8916 19.4658 19.9098 19.4198 19.9097 19.3719V17.3545C19.9098 17.3067 19.8916 17.2606 19.8588 17.2257C19.826 17.1909 19.7811 17.1699 19.7333 17.1671H17.7049ZM17.7049 28.9297H19.7333C20.2197 28.9268 20.6851 28.7316 21.028 28.3866C21.3709 28.0417 21.5633 27.5751 21.5633 27.0887V25.0713C21.5633 24.585 21.3709 24.1183 21.028 23.7734C20.6851 23.4285 20.2197 23.2332 19.7333 23.2303H17.7049C17.2185 23.2332 16.7531 23.4285 16.4102 23.7734C16.0674 24.1183 15.8749 24.585 15.8749 25.0713V27.0887C15.8749 27.5751 16.0674 28.0417 16.4102 28.3866C16.7531 28.7316 17.2185 28.9268 17.7049 28.9297ZM17.5792 24.9423C17.6121 24.9075 17.6571 24.8866 17.7049 24.8839H19.7333C19.7811 24.8867 19.826 24.9077 19.8588 24.9425C19.8916 24.9774 19.9098 25.0235 19.9097 25.0713V27.0887C19.9098 27.1366 19.8916 27.1826 19.8588 27.2175C19.826 27.2523 19.7811 27.2733 19.7333 27.2761H17.7049C17.6571 27.2733 17.6122 27.2523 17.5794 27.2175C17.5467 27.1826 17.5284 27.1366 17.5285 27.0887V25.0713C17.5283 25.0234 17.5465 24.9773 17.5792 24.9423ZM26.4359 29.1281H24.2311C24.0127 29.1253 23.8041 29.0373 23.6496 28.8828C23.4952 28.7284 23.4072 28.5197 23.4043 28.3013V24.9941C23.4043 24.7749 23.4914 24.5646 23.6465 24.4095C23.8015 24.2545 24.0118 24.1673 24.2311 24.1673C24.4504 24.1673 24.6607 24.2545 24.8157 24.4095C24.9708 24.5646 25.0579 24.7749 25.0579 24.9941V27.4745H26.4359C26.6552 27.4745 26.8655 27.5617 27.0205 27.7167C27.1756 27.8718 27.2627 28.0821 27.2627 28.3013C27.2627 28.5206 27.1756 28.7309 27.0205 28.886C26.8655 29.041 26.6552 29.1281 26.4359 29.1281ZM28.0597 28.8823C28.2141 29.0366 28.4224 29.1248 28.6407 29.1281C28.8591 29.1253 29.0677 29.0373 29.2222 28.8828C29.3766 28.7284 29.4646 28.5197 29.4675 28.3013V26.0965C29.4646 25.8782 29.3766 25.6695 29.2222 25.5151C29.0677 25.3606 28.8591 25.2726 28.6407 25.2697H26.4359C26.2166 25.2697 26.0063 25.3569 25.8513 25.5119C25.6962 25.667 25.6091 25.8773 25.6091 26.0965C25.6091 26.3158 25.6962 26.5261 25.8513 26.6812C26.0063 26.8362 26.2166 26.9233 26.4359 26.9233H27.8139V28.3013C27.817 28.5196 27.9052 28.7281 28.0597 28.8823ZM28.6407 24.7185H26.4359C26.2166 24.7185 26.0063 24.6314 25.8513 24.4764C25.6962 24.3213 25.6091 24.111 25.6091 23.8917C25.6091 23.6725 25.6962 23.4622 25.8513 23.3071C26.0063 23.1521 26.2166 23.0649 26.4359 23.0649H28.6407C28.86 23.0649 29.0703 23.1521 29.2253 23.3071C29.3804 23.4622 29.4675 23.6725 29.4675 23.8917C29.4675 24.111 29.3804 24.3213 29.2253 24.4764C29.0703 24.6314 28.86 24.7185 28.6407 24.7185ZM25.4217 21.2129H27.4501C27.9365 21.21 28.4019 21.0148 28.7448 20.6698C29.0877 20.3249 29.2801 19.8583 29.2801 19.3719V17.3545C29.2801 16.8682 29.0877 16.4015 28.7448 16.0566C28.4019 15.7117 27.9365 15.5164 27.4501 15.5135H25.4217C24.9353 15.5164 24.4699 15.7117 24.127 16.0566C23.7842 16.4015 23.5917 16.8682 23.5917 17.3545V19.3719C23.5917 19.8583 23.7842 20.3249 24.127 20.6698C24.4699 21.0148 24.9353 21.21 25.4217 21.2129ZM25.296 17.2255C25.3289 17.1907 25.3739 17.1698 25.4217 17.1671H27.4501C27.4979 17.1699 27.5428 17.1909 27.5756 17.2257C27.6084 17.2606 27.6266 17.3067 27.6265 17.3545V19.3719C27.6266 19.4198 27.6084 19.4658 27.5756 19.5007C27.5428 19.5355 27.4979 19.5565 27.4501 19.5593H25.4217C25.3739 19.5565 25.329 19.5355 25.2962 19.5007C25.2635 19.4658 25.2452 19.4198 25.2453 19.3719V17.3545C25.2451 17.3066 25.2633 17.2605 25.296 17.2255Z" fill="#252525" />
                                    </svg>

                                    <span class="share_modalfb">QR code</span>
                                </a><br>
                                </a><a href="https://www.facebook.com" target="_blank" class="facebook_link">

                                    <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.529297" y="0.767578" width="44.096" height="44.096" rx="22.048" fill="#E5E1D7" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M25.9565 12.3628C26.0681 12.3635 26.1783 12.3868 26.2806 12.4312C26.4841 12.5145 26.6467 12.6744 26.7334 12.8765C26.82 13.0786 26.8237 13.3067 26.7436 13.5115L19.9418 30.5326C19.8756 30.6784 19.7685 30.8019 19.6335 30.888C19.4985 30.9741 19.3413 31.0191 19.1812 31.0176C19.079 31.0343 18.9747 31.0343 18.8725 31.0176C18.7689 30.9767 18.6745 30.9155 18.5948 30.8376C18.5152 30.7597 18.452 30.6666 18.4088 30.5639C18.3657 30.4612 18.3435 30.3509 18.3436 30.2395C18.3438 30.1281 18.3661 30.0179 18.4095 29.9152L25.1782 12.8942C25.2384 12.7369 25.3452 12.6017 25.4843 12.5068C25.6234 12.4118 25.7881 12.3616 25.9565 12.3628ZM17.5055 16.7856C17.4404 16.6988 17.3588 16.6256 17.2653 16.5703C17.1719 16.515 17.0685 16.4786 16.961 16.4632C16.8535 16.4479 16.7441 16.4538 16.6389 16.4808C16.5337 16.5077 16.4349 16.5551 16.348 16.6203L10.5053 21.0299C10.4024 21.1068 10.3189 21.2066 10.2613 21.3214C10.2038 21.4362 10.1738 21.5629 10.1738 21.6913C10.1738 21.8198 10.2038 21.9464 10.2613 22.0612C10.3189 22.1761 10.4024 22.2759 10.5053 22.3528L16.348 26.7624C16.4349 26.8275 16.5337 26.8749 16.6389 26.9019C16.7441 26.9288 16.8535 26.9348 16.961 26.9194C17.0685 26.9041 17.1719 26.8677 17.2653 26.8124C17.3588 26.757 17.4404 26.6839 17.5055 26.597C17.5707 26.5101 17.6181 26.4113 17.645 26.3061C17.672 26.2009 17.6779 26.0915 17.6626 25.984C17.6472 25.8765 17.6108 25.7731 17.5555 25.6797C17.5002 25.5862 17.427 25.5046 17.3402 25.4395L12.3683 21.7134L17.3402 17.9432C17.5156 17.8116 17.6316 17.6157 17.6626 17.3987C17.6936 17.1816 17.6371 16.9611 17.5055 16.7856ZM34.703 21.0519L28.8602 16.6423C28.6848 16.5108 28.4643 16.4543 28.2472 16.4853C28.0302 16.5163 27.8343 16.6323 27.7027 16.8077C27.5712 16.9831 27.5147 17.2036 27.5457 17.4207C27.5767 17.6378 27.6927 17.8336 27.8681 17.9652L32.7848 21.7134L27.813 25.4836C27.6375 25.6151 27.5216 25.811 27.4906 26.0281C27.4595 26.2452 27.516 26.4657 27.6476 26.6411C27.7776 26.8012 27.9628 26.9069 28.1667 26.9375C28.3707 26.9681 28.5787 26.9214 28.75 26.8065L34.5927 22.3969C34.6954 22.3198 34.7788 22.22 34.8362 22.1052C34.8936 21.9904 34.9234 21.8638 34.9234 21.7354C34.9234 21.6071 34.8936 21.4805 34.8362 21.3657C34.7788 21.2509 34.6954 21.151 34.5927 21.074L34.703 21.0519Z" fill="#252525" />
                                    </svg>
                                    <span class="share_modalfb">Website widget</span>
                                </a>
                            </div>

                            <div class="col-xxl-6  col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 share_modal_all_iconss">
                                <a href="https://www.facebook.com" target="_blank" class="facebook_link">

                                    <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g id="x-circle" clip-path="url(#clip0_1901_3315)">
                                            <g id="Clip path group">
                                                <mask id="mask0_1901_3315" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="45" height="45">
                                                    <g id="cca">
                                                        <path id="Vector" d="M0.408203 0.456543H44.5042V44.5525H0.408203V0.456543Z" fill="white" />
                                                    </g>
                                                </mask>
                                                <g mask="url(#mask0_1901_3315)">
                                                    <g id="Group">
                                                        <path id="Vector_2" d="M22.4562 44.5525C34.633 44.5525 44.5042 34.6813 44.5042 22.5045C44.5042 10.3278 34.633 0.456543 22.4562 0.456543C10.2794 0.456543 0.408203 10.3278 0.408203 22.5045C0.408203 34.6813 10.2794 44.5525 22.4562 44.5525Z" fill="black" />
                                                        <path id="Vector_3" d="M24.3778 20.8438L31.9035 11.7563H30.1213L23.5859 19.6477L18.3679 11.7563H12.3506L20.2401 23.688L12.3506 33.2182H14.1328L21.032 24.8859L26.544 33.2182H32.5613L24.3778 20.8438ZM21.936 23.7946L21.1367 22.6058L14.7759 13.1509H17.5135L22.6488 20.7813L23.4481 21.9701L30.1213 31.888H27.38L21.9341 23.7946H21.936Z" fill="white" />
                                                    </g>
                                                </g>
                                            </g>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_1901_3315">
                                                <rect width="44.096" height="44.096" fill="white" transform="translate(0.40918 0.457031)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <span class="share_modalfb">X</span>
                                </a><br><a href="https://www.facebook.com" target="_blank" class="facebook_link">

                                    <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g id="whatsapp-circle" clip-path="url(#clip0_1901_724)">
                                            <g id="Clip path group">
                                                <mask id="mask0_1901_724" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="45" height="45">
                                                    <g id="bza">
                                                        <path id="Vector" d="M0.408203 0.0341797H44.5042V44.1302H0.408203V0.0341797Z" fill="white" />
                                                    </g>
                                                </mask>
                                                <g mask="url(#mask0_1901_724)">
                                                    <g id="Group">
                                                        <path id="Vector_2" d="M22.4562 44.1302C34.633 44.1302 44.5042 34.259 44.5042 22.0822C44.5042 9.90541 34.633 0.0341797 22.4562 0.0341797C10.2794 0.0341797 0.408203 9.90541 0.408203 22.0822C0.408203 34.259 10.2794 44.1302 22.4562 44.1302Z" fill="#25D366" />
                                                        <path id="Vector_3" fill-rule="evenodd" clip-rule="evenodd" d="M27.8133 24.4026C27.5211 24.2574 26.0917 23.5574 25.8253 23.46C25.5589 23.3645 25.3659 23.3148 25.1712 23.607C24.8802 23.9979 24.5724 24.3762 24.2488 24.7406C24.0798 24.9335 23.9108 24.9574 23.6186 24.8141C23.3283 24.6671 22.3913 24.3621 21.2797 23.3755C20.6446 22.7909 20.0997 22.1154 19.6629 21.371C19.492 21.0807 19.6445 20.9245 19.7896 20.7793C19.9182 20.6507 20.0799 20.4413 20.2251 20.2722C20.3721 20.1032 20.4198 19.9819 20.5172 19.789C20.6128 19.5961 20.565 19.4271 20.4915 19.2819C20.418 19.1368 19.8374 17.7128 19.5949 17.1322C19.3597 16.5682 19.119 16.6453 18.9408 16.6361C18.7547 16.628 18.5685 16.6243 18.3822 16.6251C18.2351 16.6289 18.0902 16.663 17.9568 16.7253C17.8234 16.7876 17.7043 16.8767 17.6069 16.9871C17.3405 17.2774 16.589 17.9792 16.589 19.4032C16.589 20.8289 17.6308 22.2051 17.7778 22.398C17.9229 22.5909 19.8282 25.516 22.7459 26.7709C23.4404 27.0685 23.9824 27.2467 24.405 27.379C25.1032 27.5995 25.7352 27.5683 26.2368 27.4948C26.7954 27.4103 27.9584 26.7929 28.2009 26.1168C28.4435 25.4406 28.4435 24.8619 28.37 24.7406C28.2965 24.6194 28.1036 24.5477 27.8133 24.4026ZM22.5034 31.6159H22.5015C20.7697 31.616 19.0694 31.1523 17.5775 30.2728L17.2229 30.0634L13.5592 31.0188L14.5367 27.4672L14.307 27.1016C13.3382 25.5676 12.8252 23.7898 12.828 21.9754C12.8298 16.6655 17.1714 12.3478 22.5089 12.3478C25.094 12.3478 27.523 13.351 29.3493 15.1718C30.2497 16.0627 30.964 17.1239 31.4504 18.2936C31.9368 19.4632 32.1856 20.7179 32.1824 21.9846C32.1788 27.2945 27.839 31.6159 22.5052 31.6159M30.7401 13.7883C29.6595 12.7067 28.3755 11.8495 26.9622 11.2662C25.5489 10.6828 24.0342 10.3848 22.5052 10.3892C16.0874 10.3892 10.8639 15.5889 10.862 21.9773C10.862 24.0185 11.3967 26.0121 12.4164 27.7685L10.7646 33.773L16.9381 32.1616C18.6458 33.0872 20.5573 33.5722 22.4997 33.5727H22.5052C28.9212 33.5727 34.1447 28.373 34.1466 21.9846C34.1466 18.8905 32.9376 15.9765 30.7401 13.7883Z" fill="white" />
                                                    </g>
                                                </g>
                                            </g>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_1901_724">
                                                <rect width="44.096" height="44.096" fill="white" transform="translate(0.40918 0.034668)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <span class="share_modalfb">WhatsApp</span>
                                </a>
                                <br>
                                </a><a href="https://www.facebook.com" target="_blank" class="facebook_link">

                                    <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.40918" y="0.612305" width="44.096" height="44.096" rx="22.048" fill="#E5E1D7" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M32.3789 13.0146H12.5357C12.0249 13.0175 11.5359 13.2217 11.1747 13.5829C10.8136 13.9441 10.6094 14.4331 10.6065 14.9438V15.495C10.6128 15.7993 10.691 16.0977 10.8347 16.3659C10.9784 16.6341 11.1835 16.8646 11.4333 17.0384L22.0163 24.9757C22.1594 25.083 22.3335 25.141 22.5124 25.141C22.6913 25.141 22.8654 25.083 23.0085 24.9757L33.5915 17.0384C33.8311 16.8587 34.0256 16.6257 34.1595 16.3578C34.2935 16.0899 34.3632 15.7945 34.3632 15.495V14.9438C34.3617 14.6863 34.3089 14.4316 34.2079 14.1946C34.107 13.9576 33.9598 13.7431 33.7752 13.5636C33.5905 13.384 33.3719 13.243 33.1322 13.1488C32.8925 13.0545 32.6364 13.0089 32.3789 13.0146ZM32.6545 15.495C32.6537 15.5377 32.6433 15.5796 32.6243 15.6177C32.6052 15.6559 32.5779 15.6893 32.5442 15.7155L22.4573 23.278L12.3703 15.7155C12.3367 15.6893 12.3094 15.6559 12.2903 15.6177C12.2712 15.5796 12.2609 15.5377 12.2601 15.495V14.9438C12.2601 14.8707 12.2891 14.8006 12.3408 14.749C12.3925 14.6973 12.4626 14.6682 12.5357 14.6682H32.3789C32.452 14.6682 32.5221 14.6973 32.5738 14.749C32.6254 14.8006 32.6545 14.8707 32.6545 14.9438V15.495ZM33.4813 18.3062C33.2629 18.309 33.0542 18.397 32.8998 18.5515C32.7454 18.7059 32.6573 18.9146 32.6545 19.133V29.275C32.6488 29.3433 32.617 29.4067 32.5656 29.4519C32.5142 29.4971 32.4473 29.5207 32.3789 29.5176H12.5357C12.4673 29.5207 12.4004 29.4971 12.349 29.4519C12.2976 29.4067 12.2657 29.3433 12.2601 29.275V19.133C12.2601 18.9137 12.173 18.7034 12.0179 18.5483C11.8629 18.3933 11.6526 18.3062 11.4333 18.3062C11.214 18.3062 11.0037 18.3933 10.8486 18.5483C10.6936 18.7034 10.6065 18.9137 10.6065 19.133V29.275C10.605 29.5288 10.6539 29.7803 10.7503 30.015C10.8468 30.2498 10.9888 30.463 11.1683 30.6424C11.3477 30.8219 11.561 30.9639 11.7957 31.0604C12.0304 31.1568 12.2819 31.2057 12.5357 31.2042H32.3789C32.6326 31.2057 32.8842 31.1568 33.1189 31.0604C33.3536 30.9639 33.5669 30.8219 33.7463 30.6424C33.9257 30.463 34.0678 30.2498 34.1642 30.015C34.2606 29.7803 34.3095 29.5288 34.3081 29.275V19.133C34.3052 18.9146 34.2172 18.7059 34.0628 18.5515C33.9083 18.397 33.6997 18.309 33.4813 18.3062ZM20.2194 17.1156C20.3743 16.9605 20.5845 16.8732 20.8037 16.873H24.1109C24.3302 16.873 24.5405 16.9601 24.6955 17.1152C24.8506 17.2703 24.9377 17.4806 24.9377 17.6998C24.9377 17.9191 24.8506 18.1294 24.6955 18.2845C24.5405 18.4395 24.3302 18.5266 24.1109 18.5266H20.8037C20.6403 18.5265 20.4805 18.4779 20.3447 18.3871C20.2089 18.2962 20.103 18.1671 20.0405 18.0161C19.978 17.8652 19.9616 17.699 19.9935 17.5387C20.0253 17.3784 20.1039 17.2312 20.2194 17.1156Z" fill="#252525" />
                                    </svg>
                                    <span class="share_modalfb">Email</span>
                                </a><br>
                                </a><a href="https://www.facebook.com" target="_blank" class="facebook_link">

                                    <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_1901_5085)">
                                            <mask id="mask0_1901_5085" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="45" height="45">
                                                <path d="M0.408203 0.189453H44.5042V44.2855H0.408203V0.189453Z" fill="white" />
                                            </mask>
                                            <g mask="url(#mask0_1901_5085)">
                                                <path d="M44.5042 22.2375C44.5042 10.0607 34.633 0.189453 22.4562 0.189453C10.2794 0.189453 0.408203 10.0607 0.408203 22.2375C0.408203 34.4142 10.2794 44.2855 22.4562 44.2855C34.633 44.2855 44.5042 34.4142 44.5042 22.2375Z" fill="#8ED500" />
                                                <path d="M24.4346 12.5913C20.9639 12.5913 18.0077 14.1843 16.3504 16.6224C16.2107 16.8172 15.9756 17.26 15.6595 17.2618C14.1419 17.2728 14.0482 15.4024 14.0004 13.7341C13.9957 13.6142 13.945 13.5007 13.8587 13.4172C13.7725 13.3337 13.6574 13.2867 13.5374 13.2858L9.14252 13.2583C9.08061 13.2583 9.01932 13.2706 8.96222 13.2945C8.90511 13.3184 8.85333 13.3534 8.8099 13.3975C8.76647 13.4417 8.73225 13.494 8.70923 13.5514C8.68622 13.6089 8.67486 13.6704 8.67584 13.7323C8.77322 17.8093 9.52285 20.5782 14.4634 21.6806C14.5949 21.7114 14.712 21.7861 14.7955 21.8922C14.879 21.9984 14.9238 22.1298 14.9228 22.2649V31.4185C14.923 31.4793 14.9353 31.5396 14.9589 31.5957C14.9826 31.6518 15.0171 31.7026 15.0604 31.7453C15.1038 31.788 15.1552 31.8217 15.2117 31.8445C15.2682 31.8672 15.3286 31.8785 15.3895 31.8778H19.6594C19.7206 31.878 19.7813 31.8662 19.8379 31.8429C19.8945 31.8197 19.9459 31.7855 19.9893 31.7423C20.0327 31.6991 20.0671 31.6478 20.0905 31.5913C20.114 31.5347 20.1261 31.4741 20.1261 31.413V21.9635C20.1261 19.8616 21.6143 17.4841 24.4402 17.4841C27.13 17.4841 28.7542 19.8671 28.7542 21.9635V31.4185C28.7542 31.4797 28.7663 31.5403 28.7898 31.5968C28.8133 31.6533 28.8477 31.7046 28.891 31.7478C28.9344 31.791 28.9858 31.8252 29.0424 31.8485C29.0991 31.8717 29.1597 31.8836 29.2209 31.8833H33.4872C33.6102 31.8828 33.7279 31.8336 33.8147 31.7465C33.9015 31.6594 33.9502 31.5414 33.9502 31.4185V21.2617C33.9502 16.4038 29.8052 12.5913 24.4346 12.5913Z" fill="white" />
                                            </g>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_1901_5085">
                                                <rect width="44.096" height="44.096" fill="white" transform="translate(0.40918 0.189941)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <span class="share_modalfb">Nextdoor</span>
                                </a><br>
                                </a><a href="https://www.facebook.com" target="_blank" class="facebook_link">

                                    <svg width="45" height="45" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.40918" y="0.767578" width="44.096" height="44.096" rx="22.048" fill="#E5E1D7" />
                                        <path d="M22.4571 19.0344C20.3846 19.0344 18.6869 20.7321 18.6869 22.8156C18.6869 24.8992 20.3736 26.5969 22.4571 26.5969C24.5406 26.5969 26.2273 24.8992 26.2273 22.8156C26.2273 20.7321 24.5406 19.0344 22.4571 19.0344ZM22.4571 24.9433C21.8947 24.9404 21.3564 24.7149 20.9598 24.3162C20.5631 23.9175 20.3405 23.378 20.3405 22.8156C20.3405 21.6471 21.2886 20.688 22.4571 20.688C23.6256 20.688 24.5737 21.6471 24.5737 22.8156C24.5737 23.9842 23.6256 24.9433 22.4571 24.9433ZM12.304 22.8156C12.304 19.7179 13.3954 16.8186 15.3797 14.6579C15.6884 14.3161 15.6663 13.798 15.3356 13.4893C15.1741 13.3416 14.961 13.2633 14.7423 13.2716C14.5236 13.2798 14.3169 13.3739 14.167 13.5334C11.8961 16.0028 10.6504 19.299 10.6504 22.8156C10.6504 26.3323 11.8961 29.6285 14.167 32.0978C14.3324 32.2742 14.5529 32.3624 14.7734 32.3624C14.9718 32.3624 15.1702 32.2852 15.3356 32.1419C15.6663 31.8333 15.6994 31.3151 15.3797 30.9734C13.3954 28.8127 12.304 25.9134 12.304 22.8156ZM30.7471 13.5334C30.5973 13.3739 30.3906 13.2798 30.1719 13.2716C29.9532 13.2633 29.7401 13.3416 29.5786 13.4893C29.2479 13.798 29.2148 14.3161 29.5345 14.6579C31.5188 16.8186 32.6102 19.7179 32.6102 22.8156C32.6102 25.9134 31.5188 28.8127 29.5345 30.9734C29.2258 31.3151 29.2479 31.8333 29.5896 32.1419C29.7506 32.2908 29.964 32.3697 30.183 32.3615C30.4021 32.3532 30.6089 32.2584 30.7582 32.0978C33.0291 29.6285 34.2748 26.3323 34.2748 22.8156C34.2748 19.299 33.0291 16.0028 30.7582 13.5334H30.7471Z" fill="#252525" />
                                        <path d="M17.4187 16.5984C17.249 16.4611 17.0318 16.3968 16.8148 16.4195C16.5978 16.4423 16.3986 16.5502 16.2611 16.7197C14.8942 18.3953 14.1445 20.567 14.1445 22.8159C14.1445 25.0648 14.8942 27.2366 16.2611 28.9122C16.4265 29.1106 16.658 29.2209 16.9005 29.2209C17.0904 29.2243 17.2749 29.1576 17.4187 29.0335C17.7714 28.7468 17.8265 28.2287 17.5399 27.876C16.4155 26.4869 15.7981 24.701 15.7981 22.827C15.7981 20.9529 16.4155 19.156 17.5399 17.778C17.677 17.6062 17.7411 17.3875 17.7184 17.1689C17.6957 16.9503 17.5881 16.7494 17.4187 16.6094V16.5984ZM28.6521 16.7197C28.5125 16.5497 28.3115 16.4417 28.0928 16.419C27.874 16.3963 27.6551 16.4608 27.4836 16.5984C27.1308 16.885 27.0757 17.4032 27.3623 17.7669C28.4868 19.1449 29.1041 20.9419 29.1041 22.8159C29.1041 24.69 28.4868 26.4869 27.3623 27.8649C27.2252 28.0367 27.1611 28.2554 27.1838 28.474C27.2065 28.6926 27.3141 28.8935 27.4836 29.0335C27.6379 29.1547 27.8253 29.2209 28.0017 29.2209C28.2442 29.2209 28.4757 29.1217 28.6411 28.9122C30.0081 27.2366 30.7577 25.0648 30.7577 22.8159C30.7577 20.567 30.0081 18.3953 28.6411 16.7197H28.6521Z" fill="#252525" />
                                    </svg>
                                    <span class="share_modalfb">Streaming widgets</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
          
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $('#prayer_button').on('click',function(e){
            e.preventDefault();
            $('#Fundraiser_loader_wrapper').show();
            var type="prayer_for_fundraise";
            var fundraise_id=<?php echo $_GET['id']; ?>;
            $.ajax({
                url:"inc/functions.php",
                method:"post",
                data:{
                    type:type,
                    fundraise_id:fundraise_id,
                },
                success:function(data){
                    // console.log(data);
                    window.location='';
                }
            })
        });

        $('.report_fundraiser').on('click', function () {
            $('.report_box').slideToggle();
        });

        $('#sendReport').on('click', function () {
            var message = $('#reportMessage').val().trim();
            var fundraise_id = $('.report_fundraiser').data('id');
            var type='save_report_message';
            if(message === ''){
                alert('Please Enter Message');
                return;
            }
            $.ajax({
                url:"inc/functions.php",
                method:"post",
                data: {
                    fundraise_id: fundraise_id,
                    message: message,
                    type: type
                },
                success: function () {
                    alert('Message sent successfully');
                    $('#reportMessage').val('');
                    $('.report_box').slideUp();
                },
                error: function () {
                    alert('Somthing went wrong');
                }
            });
        });

        //   $('#Searc_results').hide();
        $('#search_area').on('keyup',function(e){
            e.preventDefault();
            
            var val=$(this).val();
            if(val==""){
                  $('#Searc_results').hide();
            }
            var type='live_states_search';
            $.ajax({
                url:"inc/functions.php",
                method:"post",
                data:{
                    type:type,
                    val:val,
                },
                success:function(data){
                    if(data==0){
                        $('#Searc_results').hide();
                    }else{
                          $('#search_results_data').html(data);
                            $('#Searc_results').show();
                    }
                 
                }
            });
            
        });
        $(document).on('click', '.location_item', function(e){
            e.preventDefault();

            // Get the value of the 'data-state' attribute
            var state = $(this).data('state');
            
            // Redirect the user to the new URL with the state parameter
            window.location = 'fundraiser.php?state='+state;
        });
    $('.bill_type_item').on('click', function(e){
        e.preventDefault();  // Prevent the default action (like following a link)
        
        // Get the value of the 'data-bill_type' attribute from the clicked element
        var bill_type = $(this).data('bill_type');
        
        // Redirect the user to the 'fundraiser.php' page with the 'bill_type' parameter
        window.location = 'fundraiser.php?bill_type=' + bill_type;
    });
    
    $('.Religion_item').click(function(e){
        var religion = $(this).data('religion');
            window.location = 'fundraiser.php?religion=' + religion;
    });
    $('.university_item').click(function(e){
        var university = $(this).data('university');
            window.location = 'fundraiser.php?university=' + university;
    });
    $('.interest_item').click(function(e){
        var interest_item = $(this).data('interest_item');
            window.location = 'fundraiser.php?interest=' + interest_item;
    });
       $('.Medical_item').click(function(e){
        var Medical = $(this).data('medical');
            window.location = 'fundraiser.php?medical=' + Medical;
    });
    });
    $(document).ready(function() {
        $('.copy_link_btn').on('click', function() {
            // Select the text field
            var copyText = $('#linkToCopy');

            // Select the text inside the text field
            copyText.select();
            copyText[0].setSelectionRange(0, 99999); // For mobile devices

            // Copy the text to the clipboard
            document.execCommand("copy");

    
        });
 
   var v = $('#track').val();
   setPercentage(v);

    });

</script>
        <?php

    
        if(isset($_SESSION['user']) && $_SESSION['user']['IsVerify'] == 'No'){
               ?>
            <script>
                $(document).ready(function(){
                                var email = '<?php echo $_SESSION['user']['email'] ?>';
                                        $('#emaillll').val(email);
                                        $('#email_address').val(email);
                                        // Masking: first letter + ****@***.com
                                        var maskedemail = email.replace(/^(.)(.*)(@.*)$/, function(match, p1, p2, p3) {
                                            return p1 + '****' + '@***' + p3.slice(p3.lastIndexOf('.'));
                                        });
                                        
                                        $('#maskedPhone_num').html(maskedemail);
                    // Modal ko show karte hain
                    $('#Sign_Up_modal').attr('data-bs-backdrop', 'static');
                    $('#Sign_Up_modal').attr('data-bs-keyboard', 'false');
                    $('#Sign_Up_modal').modal('show');
                    
                    // Ensure modal backdrop shows
                    $('.modal-backdrop').show();   

                    // Hide other modals
                    $('#sign_up_modal_wrapper').hide();
                    $('#log_in_modal_wrapper').hide();
                    $('#sign_up_verification_number_modal').show();
                    $('#sign_up_verification_number_receive_modal').hide();
                })
     
                // $(document).ready(function(){
                       
                // });
            </script>
            <?php
    
}
        
        ?>
</html>