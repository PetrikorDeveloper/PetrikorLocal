<?php
/*
 * THEME SUPPORT
 * @PACKAGE petrikor
 *
 * TABLE OF CONTENT:
 * ----------------
 */
/* * ***************************************************************************
 * ***************  -- Template Name: Ecom Landing Page 2026 Template
 * ************************************************************************** */
get_header();

?>

<style>
    /* ============================================================
   Ecom Landing Page 2026 — Section 1 & Partnerships Bar
   To access this template: 
   - go to dashboard > pages > Shopify Ecommerce Marketing Agency > change the template to "Ecom Landing Page 2026 Template"

   !!Keep the new css in here !! 

   Some Sections are not dynamic, so to edit the content of those sections, you need to edit the code in this template file directly.
   
   For Section 1 (dynamic):
   - <p style="text-align: center; color: #00677e!important;">We help perfume, beauty & FMCG eCommerce brands scale revenue with SEO, Google Ads & CRO</p> !! this as the title !!
   - <p style="text-align: center; color: #424241; text-transform: capitalize;font-size:20px">Improve visibility, lower wasted spend, and turn more traffic into sales.</p>
<p style="text-align: center;"><a class="cta-btn red-btn has-scroll aos-init aos-animate" href="#contact-page" data-aos="zoom-in-up">Get Started Now</a> <a class="cta-btn green-btn has-scroll aos-init aos-animate" href="#our-packages" data-aos="zoom-in-up">Learn More</a></p> !! this as the content !! 
    - image from the design (the metafield (Background))
   ============================================================ */

    /* ---- Desktop banner ---- */
    /* section 1 */

    /* section 2 */

    /* section 3 */





    /* section_5 */
    .h2-section_5 {
        text-align: center;
        color: #FFFFFF !important;
        padding-top: 40px;
        padding-bottom: 40px;
        font-size: 50px;
        font-weight: 400;
        line-height: 60px;
        letter-spacing: -1px;
        font-family: 'Retroking';
    }

    .absolute-red-btn {
        position: absolute;
        top: 37px;
        right: 23px;
    }

    .bg-section_5 {
        background-position: center;
        background-size: 100% 100%;
        /* background-size: cover; */
        background-repeat: no-repeat;
    }

    .growth-stages-grid {
        display: flex;
        flex-direction: row;
    }

    .growth-stage {
        background: url('/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/paper-section_5.png');
        /* background-size:  100% 100%; */
        /* background-position: center; */
        background-repeat: no-repeat;
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 621px;
        width: 100%;
        gap: 20px;

    }

    .stage-outcome {
        background: url('/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/bg-outcome.png');
        width: 297px;
        height: 100px;
        align-content: center;
        padding: 15px 28px;
        background-size: contain;
        background-repeat: no-repeat;

    }

    .c-outcome {
        color: #00677E;
        font-family: "Nexa Bold";
        font-size: 18px;
        font-style: normal;
        font-weight: 700;
        line-height: 20px;
        letter-spacing: -0.36px;
        text-align: center;
        padding-right: 19px;

    }

    .t-outcome {
        color: #CC5541;
        text-align: center;
        font-family: Retroking;
        font-size: 25px;
        font-style: normal;
        font-weight: 400;
        line-height: 20px;
        letter-spacing: -0.5px;
        text-align: center;
    }

    .card-icon {
        width: 180px;
        height: 180px;
        margin-top: 20px;
    }

    .bg-image2026 {
        background-position: center;
        background-size: 100% 100%;
        /* background-size: cover; */
        background-repeat: no-repeat;
    }

    .card-title {
        color: #00677e;
        font-family: 'Retroking';
        font-size: 35px;
        font-style: normal;
        font-weight: 400;
        line-height: 35px;
        text-align: center;
        text-transform: capitalize;
        width: 305px;
        height: 37px;
    }

    .content-section_5 {
        color: #00677e;
        text-align: center;
        font-family: 'Retroking';
        font-size: 25px;
        font-style: normal;
        font-weight: 400;
        line-height: 20px;
        letter-spacing: -.5px;
    }

    .card-description {
        width: 286px;
        height: 101px;
        padding-bottom: 20px;
    }

    .desc-section_5 {
        color: #333;
        text-align: left;
        font-family: 'Nexa-Bold';
        font-size: 18px;
        font-style: normal;
        font-weight: 700;
        line-height: 20px;
        letter-spacing: -.36px;
    }

    /* sectio 4 - FORM SECTION STYLING */
    .email-field {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-bottom: 30px;
    }

    .email-field label {
        color: #00677e;
        font-family: 'Retroking';
        font-size: 30px;
        font-style: normal;
        font-weight: 400;
        line-height: 43px;
        letter-spacing: -.6px;
        width: 538px;
        max-width: 100%;
        text-align: left;
        margin-bottom: 10px;
    }

    .content-section_4 {
        color: #00677E;
        text-align: center;
        font-family: "Nexa-Bold";
        font-size: 26px;
        font-style: normal;
        font-weight: 700;
        line-height: 43px;
        letter-spacing: -0.52px;
    }

    .bottoms-section_4 {
        padding: 40px;
        text-align: center;
    }

    .form-group label {
        display: flex;
        color: #00677e;
        font-family: 'Retroking';
        font-size: 30px;
        font-style: normal;
        font-weight: 400;
        line-height: 43px;
        letter-spacing: -.6px;

    }

    .form-group input[type="email"] {
        background: url('/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/email.png') white 50% / cover no-repeat;
        /* box-shadow: -4px -3px 4px 0 rgba(0, 0, 0, 0.25) inset, 3px 4px 4px 0 rgba(0, 0, 0, 0.25) inset; */
        width: 528px;
        height: 66px;
        border: none;
    }

    /* Options Grid */
    .options-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 30px;
    }

    /* Option Boxes */
    .option-box {
        align-items: center;
        gap: 15px;
        position: relative;
        padding: 50px 30px 50px 104px;
    }

    .option-box input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .fake-checkbox {
        flex-shrink: 0;
        top: 50%;
        /* transform: translateY(-50%); */
        width: 57px;
        height: 57px;
        background: url('<?php echo get_template_directory_uri(); ?>/assets/img/checkbox-unchecked.png') <?= $option['background_color']; ?> 50% / cover no-repeat;
        /* box-shadow: -2px -2px 4px 0 rgba(0, 0, 0, 0.09) inset, 2px 2px 3.9px 0 rgba(0, 0, 0, 0.19) inset; */
    }

    .option-box input:checked+.fake-checkbox {
        background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/check-icon.svg');
        background-size: 20px;
        background-position: center;
        background-repeat: no-repeat;
    }

    /* Checkbox text label */
    .option-text {
        color: white;
        font-weight: 400;
        font-size: 30px;
        font-family: 'Retroking';
        text-align: left;
        flex: 1;
        word-break: break-word;
        line-height: 1.3;

    }

    /* Color variants */
    .option-box.blue {
        background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/blue-option.png');
        background-position: center;
        background-repeat: no-repeat;

    }

    .option-box.red {
        background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/red-option.png');
        background-position: center;
        background-repeat: no-repeat;
    }

    .option-box.yellow {
        background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/yellow-option.png');
        background-position: center;
        background-repeat: no-repeat;
    }

    .option-box.green {
        background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/green-option.png');
        background-position: center;
        background-repeat: no-repeat;
    }

    .h2-section_4 {
        text-align: center;
        color: #cc5541 !important;
        padding-bottom: 25px;
        padding-top: 35px;
        font-size: 50px;
        font-weight: 400;
        line-height: 60px;
        letter-spacing: -1px;
        font-family: 'Retroking';
    }

    /* section 3 */

    .h2-span-section_3 {
        font-family: 'Nexa-Bold';
        font-weight: 700;
    }

    /* list checkmark in section 3*/
    .custom-check-list {
        list-style: none;
        padding: 0;
        margin: 0;
        padding-bottom: 30px;
    }

    .custom-check-list li {
        position: relative;
        padding-left: 25px;
        margin-bottom: 6px;
        color: #5E5E5E;
        font-family: "Nexa-Bold";
        font-size: 18px;
        font-style: normal;
        font-weight: 700;
        line-height: 30px;
    }

    .custom-check-list li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 6px;
        width: 16px;
        height: 16px;

        background-image: url('/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/check-icon.svg');
        background-size: contain;
        background-repeat: no-repeat;
    }

    .bottoms-section_3 {
        text-align: left;
    }

    .title-section_3 {
        font-family: 'Retroking';
        font-size: 50px;
        font-style: normal;
        font-weight: 400;
        line-height: 60px;
        letter-spacing: -1px;
    }

    .h2-section_3 {
        text-align: left;
        color: #cc5541 !important;
        padding-bottom: 25px;
        padding-top: 35px;
        font-size: 50px;
        font-weight: 400;
        line-height: 60px;
        letter-spacing: -1px;
        font-family: 'Retroking';
    }



    /* section 2 */

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .stat-box {
        /* background-image: url('/wp-content/themes/petrikor/assets/img/beige-box.png'); */
        background-size: contain;
        background-repeat: no-repeat;
        background-position: center;

        min-height: 180px;

        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;

        padding: 20px;
        text-align: center;
    }

    .tcSection-2 {
        padding-bottom: 20px;
        margin-top: -40px;
    }

    .h2-customers {
        color: #CC5541 !important;
        text-align: center;
        font-family: "Nexa-Bold";
        font-size: 40px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;

    }

    .p-customers {
        color: #00677E !important;
        text-align: center;
        font-family: 'Nexa-Bold';
        font-size: 20px;
        font-style: normal;
        font-weight: 900;
        text-transform: uppercase;
    }

    .h2-section_2 {
        text-align: center;
        color: #CC5541 !important;
        font-family: 'Retroking' !important;
        padding-bottom: inherit;
        font-size: 50px;
        font-style: normal;
        font-weight: 400;
        line-height: 110%;
        letter-spacing: -1px;
    }

    .content-section_2 {
        padding-bottom: inherit;
        font-family: 'Nexa-Bold' !important;
        font-style: normal;
        font-weight: 700;
        line-height: 43px;
        letter-spacing: -0.7px;
        text-align: center;
        color: #00677E !important;
        font-size: 35px;
    }

    .seo-content {
        color: #00677E !important;
        text-align: center;
        font-size: 20px;
        font-family: 'Nexa-Bold';
        font-style: normal;
        font-weight: 900;
        line-height: 0px;
        text-transform: uppercase;
    }

    .landing-page .section_2 {
        background-repeat: no-repeat;
        background-position: right;

    }



    .title-p-section_2 {
        color: #CC5541 !important;
        height: 0px;
        font-size: 40px;
    }

    .smm-title {
        color: #CC5541 !important;
        height: 0px;
        font-size: 40px;
        font-weight: 700;
        font-family: 'Nexa-Bold';
    }



    /* section 1 */

    .content-section_1 {
        text-align: center;
        color: #424241;
        text-transform: capitalize;
        font-size: 21px !important;
        font-family: 'Roboto' !important;
        font-style: normal;
        font-weight: 600 !important;
        line-height: 25px;
    }


    /* more of one section  */

    .cta2-btn:after,
    .cta2-btn.red-2-btn:after,
    .cta2-btn.blue-btn:after {
        display: none !important;
    }

    .section_3 .section_4 .section_5 {
        min-height: 400px;
        padding: 40px 20px;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: scroll;
    }


    /* .ecom2026-hero.desktop-banner {
        display: block;
    }

    .ecom2026-hero.mobile-banner {
        display: none;
    } */

    @media (min-width: 992px) and (max-width: 1300px) {


        .page-top-section .header-img .container {
            position: relative;
            min-height: 425px;
            width: 100%;
        }
    }

    @media (min-width: 1301px) and (max-width: 1450px) {


        .page-top-section .header-img .container {
            position: relative;
            min-height: 500px;
            width: 100%;
        }

    }

    @media (min-width: 1451px) and (max-width: 1550px) {


        .page-top-section .header-img .container {
            position: relative;
            min-height: 565px;
            width: 100%;
        }

    }

    @media (min-width: 1551px) and (max-width: 1700px) {

        .page-top-section .header-img .container {
            position: relative;
            min-height: 650px;
            width: 100%;
        }
    }

    @media (min-width: 1701px) {

        .page-top-section .header-img .container {
            position: relative;
            min-height: 700px;
            width: 100%;
        }

    }

    @media (min-width: 992px) and (max-width: 1200px) {


        .custom-check-list {
            max-width: 650px;

        }

        .card-description {
            padding-left: 15px;
        }


        .stage-outcome {
            max-width: 275px;
        }

        .absolute-red-btn {
            top: 30px;
            right: 0px;
        }

        .growth-stage {
            background-position: center;
            flex: 1;
            min-width: 0px;
            background-size: 100% 100%;
        }

        .growth-stages-grid {
            gap: 15px;
        }
    }

    @media (min-width: 992px) and (max-width: 1024px) {


        .bottoms-section_3 {
            padding-bottom: 60px;
        }

        .h2-section_3 {
            padding-bottom: 10px;
            padding-top: 15px;

        }

        .section_3 {
            padding: 20px 10px;
        }

        .section_5 {
            padding: 60px 25px;
        }

    }




    @media (min-width: 1024px) {


        .section_3 {
            min-height: 550px;
            padding: 30px 40px;

        }

        .section_5 {
            min-height: 550px;
            padding: 80px 60px;

        }

        .bottoms-section_3 {
            padding-bottom: 40px;
        }


    }

    @media (min-width: 1440px) {

        .section_3 {
            min-height: 650px;
            padding: 80px 60px;

        }

        .section_5 {
            min-height: 650px;
            padding: 80px 60px;

        }
    }

    @media (min-width: 1920px) {


        .section_3 {
            min-height: 800px;
            padding: 100px 80px;

        }

        .section_5 {
            min-height: 700px;
            padding: 90px 60px;

        }

    }





    .page-top-section .header-img .page-title * {
        font-family: "Retroking Rough", sans-serif;
        font-weight: normal;

        padding-bottom: 7px;
    }


    .ecom2026-hero.desktop-banner {
        display: block;
        /* added by reem */
        position: relative;
    }

    .ecom2026-hero .header-img {
        aspect-ratio: 1.70;
        max-width: 100%;
        min-height: 750px;
        background-color: transparent !important;
        background-size: cover;
        background-position: center;

        /* added by reem */
        position: relative;


    }

    .ecom2026-hero .edited-width {
        /* top: 20% !important;
        max-width: 100% !important; 
        Added by reem  */
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        max-width: 90% !important;
        width: 100% !important;
        text-align: center !important;
    }

    .title-case-studies-26 {
        text-transform: none;
        text-align: center !important;
    }

    .ecom2026-hero .title-case-studies-26 {
        color: #00677e !important;
        font-size: 40px !important;
    }

    .mobile-section {
        display: none;
    }



    /* ---- Mobile banner ---- */
    .ecom2026-hero.mobile-banner {
        display: none;
    }

    .ecom2026-partnerships-bar {
        padding: 23px 16px 115px 30px !important;
    }


    .title-case-studies-26 h1 {
        font-size: 40px !important;
    }

    .title-case-studies-26 p {
        font-size: 21px !important;
    }



    /* Partnerships bar */

    .ecom2026-partnerships-bar {
        width: 100%;
        background-image: url('images/partnership-bg.png');
        background-repeat: no-repeat;
        background-position: center bottom;
        background-size: cover;

        margin-top: -54px;
    }

    @media (min-width: 1024px) {
        .ecom2026-partnerships-bar {
            padding: 60px 0px 100px;
            background-size: cover;
        }
    }

    @media (min-width: 1440px) {
        .ecom2026-partnerships-bar {
            padding: 80px 0px 150px;
            background-size: cover;

        }
    }

    @media (min-width: 1920px) {
        .ecom2026-partnerships-bar {
            padding: 100px 0px 180px;
            background-size: cover;
        }
    }

    /* Logos row */
    .ecom2026-logos {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        /* flex-wrap: wrap; */
        gap: 16px;
        margin-bottom: 28px;
    }

    .ecom2026-logos a {
        display: flex;
        align-items: center;
    }

    .ecom2026-logos img {
        width: auto;
        height: 70px;
        object-fit: contain;
    }

    /* Trust heading & text */
    /* .ecom2026-trust {
        max-width: 860px;
    } */


    .ecom2026-trust-title {
        font-family: 'Nexa-Bold', sans-serif !important;
        font-size: 30px;
        color: #00677E;
        margin-bottom: 12px;
    }

    .ecom2026-trust-content {
        font-size: 20px;
        color: #262424;
        line-height: 1.7;
        margin: 0;
        font-family: 'Nexa-Bold', sans-serif !important;
        padding-bottom: 10px;
    }



    @media (max-width: 362px) {
        /* section 1 */


        /* section 2 */


        .seo-content {
            color: #00677e !important;
            text-align: center;
            font-size: 11px;
            font-family: 'Nexa-Bold';
            font-style: normal;
            font-weight: 900;
            line-height: 0;
            text-transform: uppercase;
        }

        .title-p-section_2 {
            color: #cc5541 !important;
            height: 0;
            font-size: 29px;
        }

        .smm-title {
            color: #cc5541 !important;
            height: 0;
            font-size: 30px;
            font-weight: 700;
            font-family: 'Nexa-Bold';
        }

        .h2-customers {
            color: #cc5541 !important;
            text-align: center;
            font-family: "Nexa-Bold";
            font-size: 30px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
        }

        .p-customers {
            color: #00677e !important;
            text-align: center;
            font-family: 'Nexa-Bold';
            font-size: 11px;
            font-style: normal;
            font-weight: 900;
            text-transform: uppercase;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 15px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .stats-grid-mobile {
            display: grid;
            grid-template-rows: repeat(1, 1fr) !important;
            gap: 30px;
            max-width: 1100px;
            margin: 0 auto;
        }



        /* section 3 */
        .bottoms-section_3 {
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .bg-mobile-section_3 {
            background-image: url('/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/bg-mobile-section_3.png') !important;
            padding-bottom: 80px;
            padding-top: 40px;
        }

        .custom-check-list li {
            font-size: 13px;
        }

        /* section 4 */

        .form-group input[type=email] {
            background: url(/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/email.png) #fff 50% / cover no-repeat;
            width: 500px;
            height: 28px !important;
            border: none;
        }

        .h2-section_4 {
            text-align: center;
            color: #cc5541 !important;
            padding-bottom: 25px;
            padding-top: 35px;
            font-size: 30px;
            font-weight: 400;
            line-height: 60px;
            letter-spacing: -1px;
            font-family: 'Retroking';
        }

        /* section 5 */

        .growth-stages-grid {
            display: flex;
            flex-direction: column;
        }

        .h2-section_5 {
            font-size: 30px;
            padding-top: 70px;
        }

        p.cta2-btn-red5 {
            font-size: 10px;
        }

        .absolute-red-btn {
            position: absolute;
            top: 29px;
            right: 0px;
        }

        .card-description {
            width: 160px;
            height: 105px;
            padding-bottom: 20px;
        }

        .stage-outcome {
            background: url(data:image/png;base64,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);
            width: 184px;
            height: 100px;
            align-content: center;
            padding: 9px 23px;
            background-size: 100% 100%;
            background-repeat: no-repeat;
        }

        .c-outcome {
            color: #00677e;
            font-family: "Nexa Bold";
            font-size: 15px;
            font-style: normal;
            font-weight: 700;
            line-height: 20px;
            letter-spacing: -.36px;
            text-align: center;
            padding-right: 19px;
        }

        a.cta2-btn-5 {
            font-size: 10px !important;
        }

        .desc-section_5 {
            color: #333;
            text-align: left;
            font-family: 'Nexa-Bold';
            font-size: 12px;
            font-style: normal;
            font-weight: 700;
            line-height: 20px;
            letter-spacing: -.36px;
        }

        .growth-stage {
            background: url(/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/paper-section_5.png);
            background-repeat: no-repeat;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 621px;
            width: 100%;
            gap: 20px;
            background-size: 100% 100%;
        }

        .bg-section_5 {
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .mobile-section {
            display: block;
        }



        a.cta2-btn {
            font-size: 7px !important;
            padding: 10px 5px !important;
        }



        .ecom2026-logos {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 2px;
            margin-bottom: 28px;
            margin-top: 20px;
        }

        .ecom2026-trust-title {
            font-family: 'Nexa-Bold', sans-serif !important;
            font-size: 15px;
            color: #00677e;
            margin-bottom: 12px;
        }

        .ecom2026-trust-content {
            font-size: 13px;
            color: #262424;
            line-height: 1.7;
            margin: 0;
            font-family: 'Nexa-Bold', sans-serif !important;
        }

        .mobile-buttons .buttons-flex a {
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 30px;
            height: 35px;
            padding: 0px 9px !important;
            font-family: 'Retroking' !important;
            font-size: 13px !important;
            line-height: 1 !important;
            white-space: nowrap;
        }

        a.cta2-btn {
            color: #FFFFFF !important;
            text-align: center;
            font-family: "Retroking";
            /* font-size: 15px !important; */
            font-style: normal;
            font-weight: 400;
            line-height: 0px;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            /* padding: 10px 17px !important; */
            width: fit-content;
            height: fit-content;
        }


        .h2-section_3 {
            text-align: left;
            color: #cc5541 !important;
            padding-bottom: 25px;
            padding-top: 35px;
            font-size: 30px;
            font-weight: 400;
            line-height: 60px;
            letter-spacing: -1px;
            font-family: 'Retroking';
        }

        .content-section_2 {
            padding-bottom: inherit;
            font-family: 'Nexa-Bold' !important;
            font-style: normal;
            font-weight: 700;
            line-height: 43px;
            letter-spacing: -.7px;
            text-align: center;
            color: #00677e !important;
            font-size: 14px;
        }


        .h2-section_2 {
            text-align: center;
            color: #cc5541 !important;
            font-family: 'Retroking' !important;
            padding-bottom: inherit;
            font-size: 20px;
            font-style: normal;
            font-weight: 400;
            line-height: 110%;
            letter-spacing: -1px;
        }

        .bg-section_5 {
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .content a.cta2-btn {
            color: #fff !important;
            text-align: center;
            font-family: "Retroking";
            /* font-size: 12px; */
            font-style: normal;
            font-weight: 400;
            line-height: 0;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            /* padding: 10px 15px 10px 9px; */
            padding: 20px 20px !important;
            width: fit-content;
            height: fit-content;
        }

        .option-box {
            align-items: center;
            gap: 15px;
            position: relative;
            padding: 33px 8px 30px 70px !important;
        }

        .option-text {
            font-size: 12px;
        }

        .form-group label {
            background-size: 100% 100%;
            font-size: 20px;
        }

        .content-section_4 {
            color: #00677e;
            text-align: center;
            font-family: "Nexa-Bold";
            font-size: 16px !important;
            font-style: normal;
            font-weight: 700;
            line-height: 43px;
            letter-spacing: -.52px;
        }

        .section_2 {
            display: none;
        }

        .section_3 {
            display: none;
        }

        .section_4 {
            display: none;
        }

        .section_5 {
            display: none;
        }
    }

    @media (min-width: 768px) and (max-width: 992px) {

        /* section 5 */
        .growth-stages-grid {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 30px !important;
            justify-items: center !important;
        }

        .growth-stage:nth-child(3) {
            grid-column: 1 / span 2;
            justify-self: center;
            max-width: 500px;
        }

        .absolute-red-btn {
            position: absolute;
            top: 30px;
            right: -2px !important;
        }
    }



    @media (min-width:360px) and (max-width: 460px) {
        .mobile-section {
            display: block;
        }

        a.cta2-btn {
            color: #FFFFFF !important;
            text-align: center;
            font-family: "Retroking";
            font-size: 6px !important;
            font-style: normal;
            font-weight: 400;
            line-height: 0px;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            padding: 10px 17px !important;
            width: fit-content;
            height: fit-content;
        }

        .mobile-buttons .buttons-flex {
            display: flex !important;
            justify-content: center;
            align-items: center;

            gap: 10px;

            flex-wrap: nowrap;

            margin: 0;
            padding: 0;
        }

        .mobile-buttons {
            /* padding-bottom: 50px;
        padding-top: 20px; */
            padding: 10px 0 50px !important;
            text-align: center !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        .mobile-buttons .buttons-flex a {

            display: flex;
            justify-content: center;
            align-items: center;

            min-width: 145px;
            height: 48px;

            padding: 20px 17px !important;

            font-family: 'Retroking' !important;
            font-size: 12.8px !important;
            line-height: 1 !important;

            white-space: nowrap;
        }


        .blue-btn-mobile {
            background-image: url('/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/blue-btn-mobile');
        }

        .red-btn-mobile {
            background-image: url('/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/red-btn-mobile');
        }

        .edited-width {
            position: absolute !important;

            top: 72% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;

            width: 100%;
            z-index: 5;
            padding: 0 !important;
        }

        .title-case-studies-23 h1,
        .title-case-studies-23 p {

            font-family: 'Retroking' !important;

            /* responsive font */
            font-size: 20px !important;

            line-height: 1.05 !important;
            text-align: center !important;
            color: #00677E !important;
            font-weight: 400 !important;

            width: 100%;
            margin: 0 auto;
            margin-top: 20px !important;
        }

        /* section 1 */

        .ecom2026-hero.mobile-banner {
            display: block;
        }

        .edited-header-img-mobile {
            position: relative;
            aspect-ratio: 165/98;
            background-size: cover;
            background-position: center;
        }

        .banner-bg {
            background: url(/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/banner-bg.png);
            background-position: center;
            aspect-ratio: 165 / 98;
            background-size: 100% 100%;
        }

        .mobile-buttons .content-section_1 {


            width: min(395px, 90vw);
            max-width: 395px;

            margin: 0 auto 18px;

            color: #424241 !important;
            text-align: center !important;
            font-family: 'Roboto' !important;


            font-size: 13px !important;
            font-weight: 600 !important;
            line-height: 20px !important;
            text-transform: capitalize;


            display: block;
        }


        /* section 2 */

        .title-p-section_2 {
            color: #cc5541 !important;
            height: 0;
            font-size: 25px;
        }

        .section_2 {
            display: none;
        }

        .seo-content {
            color: #00677e !important;
            text-align: center;
            font-size: 14px;
            font-family: 'Nexa-Bold';
            font-style: normal;
            font-weight: 900;
            line-height: 0;
            text-transform: uppercase;
        }

        .smm-title {
            color: #cc5541 !important;
            height: 0;
            font-size: 25px;
            font-weight: 700;
            font-family: 'Nexa-Bold';
        }

        .h2-customers {
            color: #cc5541 !important;
            text-align: center;
            font-family: "Nexa-Bold";
            font-size: 25px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
        }

        .p-customers {
            color: #00677e !important;
            text-align: center;
            font-family: 'Nexa-Bold';
            font-size: 14px;
            font-style: normal;
            font-weight: 900;
            text-transform: uppercase;
        }


        /* section 3 */

        .section_3 {
            display: none;
        }

        .bottoms-section_3 {
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .bg-mobile-section_3 {
            background-image: url('/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/bg-mobile-section_3.png') !important;
            padding-bottom: 80px;
            padding-top: 40px;
        }

        .custom-check-list li {
            font-size: 14px;
        }

        /* section 4 */

        .section_4 {
            display: none;
        }

        .option-box {
            align-items: center;
            gap: 15px;
            position: relative;
            padding: 50px 32px 50px 79px !important;
        }

        .fake-checkbox {
            flex-shrink: 0;
            top: 50%;
            width: 47px;
            height: 47px;
            background: url(http://localhost/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/checkbox-unchecked.png) 50% / cover no-repeat;
        }

        .options-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }


        /* section 5 */

        .absolute-red-btn {
            position: absolute;
            top: 30px;
            right: 15px !important;
        }


        .ecom2026-trust-title {
            font-family: 'Nexa-Bold', sans-serif !important;
            font-size: 18px !important;
            color: #00677e;
            margin-bottom: 12px;
        }

        .mobile-section {
            display: block;
        }

        .growth-stages-grid {
            display: flex;
            flex-direction: column;
            padding-bottom: 130px;
        }

        .h2-section_5 {
            font-size: 30px;
            padding-top: 90px;
        }

        p.cta2-btn-red5 {
            font-size: 10px;
        }

        .card-description {
            width: 226px;
            height: 105px;
            padding-bottom: 20px;
        }

        .stage-outcome {
            background: url(data:image/png;base64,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);
            width: 234px;
            height: 100px;
            align-content: center;
            padding: 9px 23px;
            background-size: 100% 100%;
            background-repeat: no-repeat;
        }

        .c-outcome {
            color: #00677e;
            font-family: "Nexa Bold";
            font-size: 15px;
            font-style: normal;
            font-weight: 700;
            line-height: 20px;
            letter-spacing: -.36px;
            text-align: center;
            padding-right: 19px;
        }

        a.cta2-btn-5 {
            font-size: 12px !important;
        }

        .desc-section_5 {
            color: #333;
            text-align: left;
            font-family: 'Nexa-Bold';
            font-size: 12px;
            font-style: normal;
            font-weight: 700;
            line-height: 20px;
            letter-spacing: -.36px;
        }

        .growth-stage {
            background: url(/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/paper-section_5.png);
            background-repeat: no-repeat;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 621px;
            width: 100%;
            gap: 20px;
            /* background-size: 100% 100%; */
            background-position: center;
        }

        .bg-section_5 {
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }


        .ecom2026-trust-content {
            font-size: 14px !important;
            color: #262424;
            line-height: 1.7;
            margin: 0;
            font-family: 'Nexa-Bold', sans-serif !important;
        }

        .ecom2026-logos {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 5px !important;
            margin-bottom: 28px;
        }



        a.cta2-btn {
            font-size: 10px !important;
            padding: 10px 7px !important;
        }

        .section_5 {
            display: none;
        }
    }

    /* kenet 3emleh men 500 lal 768 */

    /* .title-case-studies-23 h1,
        .title-case-studies-23 p {
            font-size: 25px !important;
            margin-top: 50px !important;
        } */



    @media (max-width: 768px) {



        .section_2 {
            display: none;
        }

        .section_3 {
            display: none;
        }

        .section_4 {
            display: none;
        }

        .section_5 {
            display: none;
        }


        .mobile-section {
            display: block;
        }


        .buttons-flex {
            /* display: flex;
            flex-direction: column;
            gap: 15px; */
            align-items: center;
        }

        a.cta2-btn {
            color: #FFFFFF !important;
            text-align: center;
            font-family: "Retroking";
            font-size: 15px !important;
            font-style: normal;
            font-weight: 400;
            line-height: 0px;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            padding: 10px 10px !important;
            width: fit-content;
            height: fit-content;
        }

        /* section 1 */

        .title-case-studies-23 h1,
        .title-case-studies-23 p {
            font-size: 25px !important;
            margin-top: 50px !important;
        }

        .mobile-buttons .buttons-flex a {
            height: 28px !important;
            padding: 5px 10px !important;
        }

        .ecom2026-trust-title {
            font-size: 30px !important;
        }

        .ecom2026-trust-content {
            font-size: 14px !important;
        }

        .content-section_1 {
            font-size: 14px !important;
        }

        .mobile-buttons .content-section_1{
            font-size: 14px !important;
        }


        /* section 2 */

        /* .stats-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 30px;
            max-width: 1100px;
            margin: 0 auto;
        } */



        .content-section_2 {
            padding-bottom: inherit;
            font-family: 'Nexa-Bold' !important;
            font-style: normal;
            font-weight: 700;
            line-height: 110%;
            letter-spacing: -.7px;
            text-align: center;
            color: #00677e !important;
            font-size: 14px !important;
        }

        .content a.cta3-btn {
            font-size: 14px !important;
            padding: 5px 20px !important;
        }

        .h2-section_2 {
            text-align: center;
            color: #cc5541 !important;
            font-family: 'Retroking' !important;
            padding-bottom: inherit;
            font-size: 25px;
            font-style: normal;
            font-weight: 400;
            line-height: 60px;
            letter-spacing: -1px;
        }

        .stat-box {
            min-height: 140px !important;
        }

        .title-p-section_2 {
            font-size: 18px !important;
        }

        .smm-title {
            font-size: 18px !important;

        }


        .p-customers {
            font-size: 14px !important;
        }

        .seo-content {
            font-size: 14px !important;
        }

        .h2-customers {
            font-size: 18px !important;

        }

        .stats-grid-mobile {
            display: grid;
            grid-template-rows: repeat(1, 1fr) !important;
            gap: 30px;
            max-width: 1100px;
            margin: 0 auto;
        }



        /* section 3 */

        .content a.cta2-btn {
            padding: 10px 20px !important;
        }


        .h2-section_3 {
            text-align: left;
            color: #cc5541 !important;
            padding-bottom: 25px;
            padding-top: 35px;
            font-size: 30px;
            font-weight: 400;
            line-height: 60px;
            letter-spacing: -1px;
            font-family: 'Retroking';
        }

        .custom-check-list li{
            font-size: 14px !important;
        }

        /* section 4 */

        .form-group input[type=email] {
            background: url(/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/email.png) #fff 50% / cover no-repeat;
            width: 500px;
            height: 42px !important;
            border: none;
        }

        .option-text {
            font-size: 16px;
        }

        .form-group label {
            background-size: 100% 100%;
            font-size: 18px;
        }


        .h2-section_4 {
            text-align: center;
            color: #cc5541 !important;
            padding-bottom: 25px;
            padding-top: 35px;
            font-size: 30px;
            font-weight: 400;
            line-height: 60px;
            letter-spacing: -1px;
            font-family: 'Retroking';
        }

        .option-box {
            align-items: center;
            gap: 15px;
            position: relative;
            padding: 50px 50px 50px 110px !important;
        }

        .content-section_4 {
            font-size: 14px !important;
        }

        /* section 5 */
        .content-section_5 {
            font-size: 14px !important;
        }

        .bg-section_5 {
            background-position: right !important;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .absolute-red-btn {
            position: absolute;
            top: 30px;
            right: 83px !important;
        }

        .card-title{
            font-size: 20px !important;
        }

        .desc-section_5{
            font-size: 14px !important;
        }

        .t-outcome{
            font-size: 18px !important;
        }

        .c-outcome{
            font-size: 14px;
        }
        .stage-outcome{
            width: 270px !important;
            margin-bottom: 5px !important;
        }
    }

    @media (max-width: 992px) {

        /* section 1 */


        /* section 2 */

        /* section 3 */

        /* section 4 */

        /* section 5 */
        .ecom2026-partnerships-bar {
            width: 100%;
            background-image: url('images/partnership-mobile-bg.png');
            background-repeat: no-repeat;
            background-position: center bottom;
            background-size: cover;
            margin-top: -54px;
            padding: 23px 16px 55px 30px !important;
        }


    }

    @media (min-width: 461px) and (max-width: 992px) {

        /* section 1 */

         a.cta2-btn {
            color: #fff !important;
            text-align: center;
            font-family: "Retroking";
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: 0;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            padding: 10px 17px !important;
            width: fit-content;
            height: fit-content;
        }

        .mobile-buttons .content-section_1 {


            width: min(395px, 90vw);
            max-width: 395px;

            margin: 0 auto 18px;

            color: #000 !important;
            text-align: center !important;
            font-family: 'Roboto' !important;


            font-size: 18px;
            font-weight: 600 !important;
            line-height: 20px !important;
            text-transform: capitalize;


            display: block;
        }

        .banner-bg {
            background: url(/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/banner-bg.png);
            background-position: center;
            aspect-ratio: 165 / 98;
            background-size: 100% 100%;
        }


        /* section 2 */

        .title-p-section_2 {
            color: #cc5541 !important;
            height: 0;
            font-size: 30px;
        }

        .h2-section_2 {
            font-size: 30px;
            line-height: 110%;
        }

        .stats-grid-mobile {
            display: grid;
            grid-template-rows: repeat(1, 1fr) !important;
            gap: 30px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .seo-content {
            color: #00677e !important;
            text-align: center;
            font-size: 18px;
            font-family: 'Nexa-Bold';
            font-style: normal;
            font-weight: 900;
            line-height: 0;
            text-transform: uppercase;
        }

        .content-section_2 {
            padding-bottom: inherit;
            font-family: 'Nexa-Bold' !important;
            font-style: normal;
            font-weight: 700;
            line-height: 110%;
            letter-spacing: -.7px;
            text-align: center;
            color: #00677e !important;
            font-size: 20px;
        }

        .smm-title {
            color: #cc5541 !important;
            height: 0;
            font-size: 30px;
            font-weight: 700;
            font-family: 'Nexa-Bold';
        }

        .h2-customers {
            color: #cc5541 !important;
            text-align: center;
            font-family: "Nexa-Bold";
            font-size: 30px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
        }

        .p-customers {
            color: #00677e !important;
            text-align: center;
            font-family: 'Nexa-Bold';
            font-size: 18px;
            font-style: normal;
            font-weight: 900;
            text-transform: uppercase;
        }


        /* section 3 */
        .bg-mobile-section_3 {
            background-image: url('/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/bg-mobile-section_3.png') !important;
            padding-bottom: 80px;
            padding-top: 40px;
        }

        .bottoms-section_3 {
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .custom-check-list li {
            font-size: 18px;
        }

        .content a.cta2-btn {
            font-size: 14px !important;
            padding: 15px 20px !important;
        }

        .content a.cta3-btn {
            font-size: 14px !important;
            padding: 5px 17px !important;
        }

        .h2-section_3 {
            text-align: left;
            color: #cc5541 !important;
            padding-bottom: 25px;
            padding-top: 35px;
            font-size: 30px;
            font-weight: 400;
            line-height: 60px;
            letter-spacing: -1px;
            font-family: 'Retroking';
        }

        /* section 4 */

        .form-group input[type=email] {
            background: url(/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/email.png) #fff 50% / cover no-repeat;
            width: 500px;
            height: 60px;
            border: none;
        }

        .option-box {
            align-items: center;
            gap: 15px;
            position: relative;
            padding: 50px 70px 50px 180px;
        }

        .form-group label {
            font-size: 18px;
        }

        .option-text {
            color: #fff;
            font-weight: 400;
            font-size: 20px;
            font-family: 'Retroking';
            text-align: left;
            flex: 1;
            word-break: break-word;
            line-height: 1.3;
        }

        .h2-section_4 {
            text-align: center;
            color: #cc5541 !important;
            padding-bottom: 25px;
            padding-top: 35px;
            font-size: 30px;
            font-weight: 400;
            line-height: 60px;
            letter-spacing: -1px;
            font-family: 'Retroking';
        }

        .email-field label {
            color: #00677e;
            font-family: 'Retroking';
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: 43px;
            letter-spacing: -.6px;
            width: 500px;
            max-width: 100%;
            text-align: left;
            margin-bottom: 10px;
        }

        .options-grid {
            display: block;
            gap: 15px;
            margin-bottom: 30px;
        }

        .content-section_4 {
            color: #00677e;
            text-align: center;
            font-family: "Nexa-Bold";
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: 43px;
            letter-spacing: -.52px;
        }


        /* section 5 */

        .absolute-red-btn {
            position: absolute;
            top: 30px;
            right: 175px;
        }

        .growth-stage {
            background: url(/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/paper-section_5.png);
            background-repeat: no-repeat;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 621px;
            width: 100%;
            gap: 18px;
            background-position: center;
        }

        .card-description {
            width: 286px;
            height: 86px;
            /* padding-bottom: 20px; */
        }

        .stage-outcome {
            background: url(data:image/png;base64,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);
            width: 297px;
            height: 100px;
            align-content: center;
            padding: 15px 28px;
            background-size: contain;
            background-repeat: no-repeat;
            margin-bottom: 20px;
        }

        .card-title {
            color: #00677e;
            font-family: 'Retroking';
            font-size: 30px;
            font-style: normal;
            font-weight: 400;
            line-height: 35px !important;
            text-align: center;
            text-transform: capitalize;
            width: 305px;
            height: 37px;
        }

        .desc-section_5 {
            color: #333;
            text-align: left;
            font-family: 'Nexa-Bold';
            font-size: 16px;
            font-style: normal;
            font-weight: 700;
            line-height: 20px;
            letter-spacing: -.36px;
        }

        .content-section_5 {
            font-size: 18px !important;
        }

        .h2-section_5 {
            padding-top: 135px;
            padding-bottom: 40px;
            font-size: 30px;
            line-height: 110%;
        }

        .bg-section_5 {
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .growth-stages-grid {
            display: flex;
            flex-direction: column;
            padding-bottom: 130px;
        }


        .mobile-buttons {
            /* padding-bottom: 50px;
        padding-top: 20px; */
            padding: 10px 0 50px;
            text-align: center;
            width: 100%;
            max-width: 100%;
        }



        .mobile-buttons .buttons-flex {
            display: flex !important;
            justify-content: center;
            align-items: center;

            gap: 18px;

            flex-wrap: nowrap;

            margin: 0;
            padding: 0;
        }

        .mobile-buttons .buttons-flex a {

            display: flex;
            justify-content: center;
            align-items: center;

            min-width: 145px;
            height: fit-content;

            padding: 5px 20px !important;

            font-family: 'Retroking' !important;
            font-size: 14px !important;
            line-height: 1 !important;

            white-space: nowrap;
        }


        .blue-btn-mobile {
            background-image: url('/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/blue-btn-mobile');
        }

        .red-btn-mobile {
            background-image: url('/petrikor/PetrikorLocal/wp-content/themes/petrikor/assets/img/red-btn-mobile');
        }


        .ecom2026-hero.mobile-banner {
            display: block;
        }

        .edited-header-img-mobile {
            position: relative;
            aspect-ratio: 165/98;
            background-size: cover;
            background-position: center;
        }

        .edited-width {
            position: absolute !important;

            top: 72% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;

            width: 100%;
            z-index: 5;
            padding: 0 !important;
        }

        .title-case-studies-23 h1,
        .title-case-studies-23 p {
            font-family: 'Retroking';
            font-size: 30px;
            line-height: 41px;
            text-align: center;
            color: #00677e;
            font-weight: 400;
            width: 100%;
            margin: 0px auto;
            margin-top: 50px;
        }

        /* .title-case-studies-23 h1,
        .title-case-studies-23 p {
            font-family: 'Retroking' !important;
            font-size: 23px !important;
            line-height: 105% !important;
            text-align: center !important;
            color: #00677E !important;
            font-weight: 400 !important;

            max-width: 384px;
            width: 100%;
            margin: 0 auto;
        } */


        .bg-image2026 {
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .ecom2026-trust-title {
            font-family: 'Nexa-Bold', sans-serif !important;
            font-size: 30px;
            color: #00677e;
            margin-bottom: 12px;
        }



        .buttons-flex {
            /* display: flex;
            flex-direction: column;
            gap: 15px; */
            align-items: center;
        }

        /* a.cta2-btn {
            color: #FFFFFF !important;
            text-align: center;
            font-family: "Retroking";
            font-size: 14px !important;
            font-style: normal;
            font-weight: 400;
            line-height: 0px;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            padding: 10px 17px !important;
            width: fit-content;
            height: fit-content;
        } */

        a.cta2-btn-5 {

            font-size: 14px !important;
            padding: 5px 25px !important;

        }

        .mobile-section {
            display: block;
        }

        .section_2 {
            display: none;
        }

        .section_3 {
            display: none;
        }

        .section_4 {
            display: none;
        }

        .section_5 {
            display: none;
        }

        .section_2 .section_3 .section_4 .section_5 {
            display: none;
        }

        .ecom2026-hero.desktop-banner {
            display: none;
        }

        /* .edited-width {
            padding: 70px 0px 30px 0px !important;
        position: absolute !important;
        top: 70% !important;
        left: 50%;
        transform: translate(-50%, -50%) !important;

        width: 100%;
        max-width: 384px;

        padding: 0 !important;
        margin: 0 auto;
    }

    */
        /* .ecom2026-partnerships-bar {
            padding: 20px 16px 30px;
        } */

        .ecom2026-logos {
            gap: 10px;
            padding: 12px;
        }

        .ecom2026-logos img {
            height: 44px;
        }



        .ecom2026-trust-content {
            font-size: 20px;
            color: #262424;
            line-height: 1.7;
            margin: 0;
            font-family: 'Nexa-Bold', sans-serif !important;
            margin-bottom: 25px;
        }
    }
</style>

<div id="primary" class="content-area">
    <section class=" ecom-landing page-main-content">

        <?php $landing_page_section_1 = get_field('section_1'); ?>
        <?php if (!empty($landing_page_section_1) && $landing_page_section_1['display'] === 'true') : ?>

            <!-- Desktop Banner -->
            <header class="page-top-section has-clouds desktop-banner ecom2026-hero">
                <section class="header-img edited-header-img " style="background-image: url(<?= $landing_page_section_1['background']; ?>);" data-aos="fade-down">
                    <div class="container">
                        <div class="page-title edited-width" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="200" data-aos-easing="ease-in-sine">
                            <div class="title-case-studies-26"><?= $landing_page_section_1['title']; ?></div>
                            <div class="content" data-aos="fade-up">
                                <?= $landing_page_section_1['content']; ?>
                            </div>
                        </div>
                    </div>
                </section>
                <?php if ($landing_page_section_1['has_clouds'] == 'true') : ?>
                    <?php get_template_part('template-parts/content', 'clouds'); ?>
                <?php endif; ?>
            </header>

            <!-- Mobile Banner -->
            <header class="page-top-section has-clouds mobile-banner mobile-section">
                <section class="edited-header-img-mobile banner-bg" data-aos="fade-down">
                    <div class="container">
                        <div class="page-title edited-width " data-aos="fade-right" data-aos-duration="1500" data-aos-offset="200" data-aos-easing="ease-in-sine">
                            <div class="title-case-studies-23"><?= $landing_page_section_1['title']; ?></div>
                        </div>
                    </div>
                </section>
                <div class="container mobile-buttons">
                    <?= $landing_page_section_1['content']; ?>
                </div>
                <?php if ($landing_page_section_1['has_clouds'] == 'true') : ?>
                    <?php get_template_part('template-parts/content', 'clouds'); ?>
                <?php endif; ?>
            </header>

            <!-- Partnerships Bar -->

            <div class="ecom2026-partnerships-bar">
                <div class="container">
                    <div class="ecom2026-logos">
                        <a href="https://certification-searchads.apple.com/certificate/I1Jqd1alNh/Saleem-El-Deek" target="_blank">
                            <img style=" width: 105px; height: auto;" src="<?= BASE_URL; ?>images/apple01.svg">
                        </a>
                        <a href="https://www.google.com/partners/agency?id=7117290179" target="_blank">
                            <img style=" width: 105px; height: auto;" src="<?= BASE_URL; ?>images/google.svg">
                        </a>
                        <a href="https://www.semrush.com/agencies/petrikor-solutions/" rel="noreferrer noopener" target="_blank">
                            <img style=" width: 105px; height: auto;" src="<?= BASE_URL; ?>images/semrush-badge.svg">
                        </a>
                        <a href="https://www.credly.com/badges/b19447ac-1321-421b-8816-8379186785bf/public_url" target="_blank">
                            <img style=" width: 105px; height: auto;" src="<?= BASE_URL; ?>images/meta-certified-media-planning-professional.png">
                        </a>
                        <a href="https://www.credly.com/badges/d9c5d314-5e2c-4e53-810c-65d68d551e7f/public_url" target="_blank">
                            <img style=" width: 105px; height: auto;" src="<?= BASE_URL; ?>images/meta-certified-creative-strategy-professional.png">
                        </a>
                        <a href="https://www.credly.com/badges/5022b150-1ae7-4e80-87d8-51ff73832fe3/public_url" target="_blank">
                            <img style=" width: 105px; height: auto;" src="<?= BASE_URL; ?>images/meta-certified-digital-marketing-associate.png">
                        </a>
                        <a href="https://www.credly.com/badges/366b87db-0ac2-4b05-9650-06ab8272a22b/public_url" target="_blank">
                            <img style=" width: 105px; height: auto;" src="<?= BASE_URL; ?>images/meta-certified-media-buying-professional.png">
                        </a>
                        <a href="https://www.designrush.com/agency/profile/petrikor-solutions" target="_blank">
                            <img style=" height: auto;" src=" <?= BASE_URL; ?>images/designrush-2023.svg">
                        </a>
                        <a>
                            <img style="width: 190px; height: auto;" src="<?= BASE_URL; ?>images/shopify-partner.svg">
                        </a>
                    </div>
                    <div class="ecom2026-trust" data-aos="fade-down">
                        <h2 class="ecom2026-trust-title">Trusted by eCommerce brands using Google, Meta &amp; Shopify</h2>
                        <p class="ecom2026-trust-content">Petrikor is an eCommerce growth agency specializing in SEO, paid advertising, and conversion rate optimization. We help Shopify and eCommerce brands increase online revenue through integrated digital growth strategies across Google, Meta, and on-site UX improvements.</p>
                    </div>
                </div>
            </div>

        <?php endif; ?>



        <?php $landing_page_section_2 = get_field('section_2'); ?>
        <?php if (!empty($landing_page_section_2) && $landing_page_section_2['display'] === 'true') : ?>
            <div class="section_2  has-clouds " style="background-image: url(<?= $landing_page_section_2['background_right_image']; ?>); background-repeat: no-repeat;
    background-position: right; padding-bottom: 182px;">
                <div class="container">
                    <div class="tcSection-2">
                        <?= $landing_page_section_2['title']; ?>
                    </div>

                    <div class="stats-grid">

                        <div class="stat-box" data-aos="fade-down" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/beige-box.png');">
                            <h2 class="title"><?= $landing_page_section_2['seo_title']; ?></h2>
                            <p class="aos-init aos-animate"><?= $landing_page_section_2['seo_content'] ?></p>
                        </div>
                        <div class="stat-box" data-aos="fade-down" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/beige-box.png');">
                            <h2 class="title"><?= $landing_page_section_2['sem_title']; ?></h2>
                            <p class="aos-init aos-animate"><?= $landing_page_section_2['sem_content'] ?></p>
                        </div>

                        <div class="stat-box" data-aos="fade-down" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/beige-box.png');">
                            <h2 class="title"><?= $landing_page_section_2['smm_title']; ?></h2>
                            <p class="aos-init aos-animate"><?= $landing_page_section_2['smm_content'] ?></p>
                        </div>
                        <div class="stat-box" data-aos="fade-down" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/beige-box.png');">
                            <h2 class="title h2-customers">+121%</h2>
                            <p class="aos-init aos-animate p-customers">new customers</p>
                        </div>

                    </div>
                </div>
                <?php if ($landing_page_section_2['has_clouds'] == 'true') : ?>
                    <?php get_template_part('template-parts/content', 'clouds'); ?>
                <?php endif; ?>

            </div>




            <!-- mobile-version -->
            <div class=" mobile-section " data-aos="fade-up" style="background-image: url(<?= $landing_page_section_2['background_right_image']; ?>); background-repeat: no-repeat;
    background-position: right; padding-bottom: 20px;">
                <div class="container">
                    <div class="tcSection-2">
                        <?= $landing_page_section_2['title']; ?>
                    </div>

                    <div class="stats-grid-mobile">

                        <div class="stat-box" data-aos="fade-down" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/beige-box.png');">
                            <h2 class="title"><?= $landing_page_section_2['seo_title']; ?></h2>
                            <p class="aos-init aos-animate"><?= $landing_page_section_2['seo_content'] ?></p>
                        </div>
                        <div class="stat-box" data-aos="fade-down" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/beige-box.png');">
                            <h2 class="title"><?= $landing_page_section_2['sem_title']; ?></h2>
                            <p class="aos-init aos-animate"><?= $landing_page_section_2['sem_content'] ?></p>
                        </div>


                        <div class="stat-box" data-aos="fade-down" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/beige-box.png');">
                            <h2 class="title"><?= $landing_page_section_2['smm_title']; ?></h2>
                            <p class="aos-init aos-animate"><?= $landing_page_section_2['smm_content'] ?></p>
                        </div>
                        <div class="stat-box" data-aos="fade-down" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/beige-box.png');">
                            <h2 class="title h2-customers">+121%</h2>
                            <p class="aos-init aos-animate p-customers">new customers</p>
                        </div>

                    </div>
                </div>

            </div>

        <?php endif; ?>

        <!-- mobile-version -->
        <!-- <div class="row disp-flexcenter monthly-newsletter">
                        <div class="col-sm-3 column-1">
                            <p>Subscribe to Our Newsletter</p>
                        </div>
                        <div class="col-sm-5 column-2">
                            <?php echo do_shortcode('[newsletter_form button_label="Hit it!"]
                                [newsletter_field name="email" placeholder="Your best email"]
                                [/newsletter_form]'); ?>
                            <div class="notification_message">
                                <small class="popup_msg"> </small>
                            </div>
                        </div>

                    </div> -->






        <!--Contact-->
        <?php
        // global $petrikor_options;

        // $lang = get_bloginfo("language");

        // $facebook = array_key_exists("facebook", $petrikor_options) ? $petrikor_options['facebook'] : "";
        // $gplus = array_key_exists("gplus", $petrikor_options) ? $petrikor_options['gplus'] : "";
        // $linkedin = array_key_exists("linkedin", $petrikor_options) ? $petrikor_options['linkedin'] : "";
        // $be = array_key_exists("be", $petrikor_options) ? $petrikor_options['be'] : "";
        // $instagram = array_key_exists("instagram", $petrikor_options) ? $petrikor_options['instagram'] : "";
        // $twitter = array_key_exists("twitter", $petrikor_options) ? $petrikor_options['twitter'] : "";
        // $pinterest = array_key_exists("pinterest", $petrikor_options) ? $petrikor_options['pinterest'] : "";
        // $youtube = array_key_exists("youtube", $petrikor_options) ? $petrikor_options['youtube'] : "";
        // $tiktok = 'https://www.tiktok.com/@petrikor.solutions';
        ?>
        <!-- <div class="contact-form section-in-page section_contact">
            <div class="container">
                <h2 class="title aos-init aos-animate" data-aos="fade-down">
                    <p style="text-align: center; color: #00677e !important;">Check the Service(s) You're Interested to Get</p>
                </h2>

                <div class="row contact-row">
                    <div class="col-sm-12 col-md-6 col-lg-6 column-1 services" data-aos="fade-left">
                        <div class="row">
                            <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                <img src="https://petrikorsolutions.com/wp-content/uploads/2024/05/seo.svg" />
                                <span>SEO</span>

                            </div>
                            <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                <img src="https://petrikorsolutions.com/wp-content/uploads/2024/05/ppc.svg" />
                                <span>Pay-Per-Click Campaign Management</span>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                <img src="https://petrikorsolutions.com/wp-content/uploads/2024/05/cro.svg" />
                                <span>Conversion Rate Optimization</span>
                            </div>
                            <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                <img src="https://petrikorsolutions.com/wp-content/uploads/2024/05/ppe.svg" />
                                <span>Product Page Enhancements</span>
                            </div>

                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-6 column-2" data-aos="fade-left">
                        <div class="form-sec">
                            <?php
                            echo do_shortcode('[contact-form-7 id="6f2c3ee" title="Ecom Landing Page Contact 2024"]');
                            ?>
                        </div>
                    </div>
                </div>

            </div>
        </div> -->


        <!--Our Packages-->
        <?php $landing_page_section_3 = get_field('section_3'); ?>
        <?php if (!empty($landing_page_section_3) && $landing_page_section_3['display'] === 'true') : ?>

            <div id="our-packages" class=" section_3 bg-image2026 has-clouds" style="background-image: url(<?= $landing_page_section_3['background']; ?>);">
                <div class="container">
                    <div class="title title-section_3" data-aos="fade-down"><?= $landing_page_section_3['title']; ?></div>
                    <div class="content content-section_3" data-aos="fade-up">
                        <?= $landing_page_section_3['content']; ?>

                    </div>
                </div>
                <?php if ($landing_page_section_3['has_clouds'] == 'true') : ?>
                    <?php get_template_part('template-parts/content', 'clouds'); ?>
                <?php endif; ?>
            </div>

            <!-- mobile version -->

            <div class="bg-image2026 has-clouds  mobile-section bg-mobile-section_3">
                <div class="container">
                    <div class="title title-section_3" data-aos="fade-down"><?= $landing_page_section_3['title']; ?></div>
                    <div class="content content-section_3" data-aos="fade-up">
                        <?= $landing_page_section_3['content']; ?>

                    </div>
                </div>
            </div>

        <?php endif; ?>



</div>


<!--Our Promises-->
<!-- section-in-page section-promises -->
<?php $landing_page_section_4 = get_field('section_4'); ?>
<?php if (!empty($landing_page_section_4) && $landing_page_section_4['display'] === 'true') : ?>

    <div class="section_4 bg-image2026 has-clouds" style="background-image: url(<?= $landing_page_section_4['background']; ?>);">
        <div class="container">
            <div class="title title-section_4" data-aos="fade-down"><?= $landing_page_section_4['title']; ?></div>
            <form method="Post">
                <div class="form-group">
                    <!-- Email -->
                    <div class="email-field" data-aos="fade-up">
                        <label for="email">Your Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <!-- Options -->
                    <div class="options-grid" data-aos="fade-up">
                        <?php
                        $form_options = $landing_page_section_4['form_options'];
                        if (!empty($form_options)) :
                            foreach ($form_options as $option) :
                        ?>
                                <label class=" option-box <?= $option['background_color']; ?>">
                                    <input type="checkbox" name="services[]" value="<?= $option['value']; ?>" />
                                    <span class="fake-checkbox"></span>
                                    <span class="option-text"> <?= $option['option_label'] ?> </span>

                                </label>
                        <?php
                            endforeach;
                        endif;
                        ?>

                    </div>


                </div>
            </form>
            <div class="content" data-aos="fade-up">
                <?= $landing_page_section_4['content']; ?>
            </div>
        </div>

        <?php if ($landing_page_section_4['has_clouds'] == 'true') : ?>
            <?php get_template_part('template-parts/content', 'clouds'); ?>
        <?php endif; ?>
    </div>


    <!-- mobile version -->

    <div class="bg-image2026  mobile-section has-clouds" style="background-image: url(<?= $landing_page_section_4['background']; ?>);">
        <div class="container">
            <div class="title title-section_4" data-aos="fade-down"><?= $landing_page_section_4['title']; ?></div>
            <form method="Post">
                <div class="form-group">
                    <!-- Email -->
                    <div class="email-field" data-aos="fade-up">
                        <label for="email">Your Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <!-- Options -->
                    <div class="options-grid" data-aos="fade-up">
                        <?php
                        $form_options = $landing_page_section_4['form_options'];
                        if (!empty($form_options)) :
                            foreach ($form_options as $option) :
                        ?>
                                <label class=" option-box <?= $option['background_color']; ?>">
                                    <input type="checkbox" name="services[]" value="<?= $option['value']; ?>" />
                                    <span class="fake-checkbox"></span>
                                    <span class="option-text"> <?= $option['option_label'] ?> </span>

                                </label>
                        <?php
                            endforeach;
                        endif;
                        ?>

                    </div>


                </div>
            </form>
            <div class="content" data-aos="fade-up">
                <?= $landing_page_section_4['content']; ?>
            </div>
        </div>
    </div>




<?php endif; ?>

<!--Our Promises-->
<?php $landing_page_section_5 = get_field('section_5'); ?>
<?php if (!empty($landing_page_section_5) && $landing_page_section_5['display'] === 'true') : ?>

    <div class=" section_5 bg-section_5 has-clouds" style="background-image: url(<?= $landing_page_section_5['background']; ?>);">
        <div class="container">
            <h2 class="title" data-aos="fade-down"><?= $landing_page_section_5['title']; ?></h2>

            <div class="growth-stages-grid" data-aos="fade-up">
                <?php
                $growth_stages = $landing_page_section_5['growth_stages'];
                if (!empty($growth_stages)) :
                    foreach ($growth_stages as $stage) :
                ?>
                        <div class="growth-stage" data-aos="fade-up" data-aos-delay="100">
                            <?php if (!empty($stage['icon'])) : ?>
                                <div class=" card-icon">
                                    <img src="<?= $stage['icon']['url']; ?>" alt="<?= $stage['stage_name']; ?>">
                                </div>
                            <?php endif; ?>

                            <h3 class="card-title">
                                <?= $stage['stage_name']; ?>
                            </h3>

                            <div class="card-description">
                                <?= $stage['description']; ?>
                            </div>

                            <div class="stage-outcome">
                                <?= $stage['outcome']; ?>
                            </div>
                            <div>
                                <?= $stage['button']; ?>
                            </div>

                        </div>

                <?php
                    endforeach;
                endif;
                ?>
            </div>
        </div>

        <?php if ($landing_page_section_5['has_clouds'] == 'true') : ?>
            <?php get_template_part('template-parts/content', 'clouds'); ?>
        <?php endif; ?>
    </div>

    <!-- mobile version -->
    <div class=" bg-section_5  mobile-section has-clouds" style="background-image: url(<?= $landing_page_section_5['background']; ?>);">
        <div class="container">
            <h2 class="title" data-aos="fade-down"><?= $landing_page_section_5['title']; ?></h2>

            <div class="growth-stages-grid" data-aos="fade-up">
                <?php
                $growth_stages = $landing_page_section_5['growth_stages'];
                if (!empty($growth_stages)) :
                    foreach ($growth_stages as $stage) :
                ?>
                        <div class="growth-stage" data-aos="fade-up" data-aos-delay="100">
                            <?php if (!empty($stage['icon'])) : ?>
                                <div class=" card-icon">
                                    <img src="<?= $stage['icon']['url']; ?>" alt="<?= $stage['stage_name']; ?>">
                                </div>
                            <?php endif; ?>

                            <h3 class="card-title">
                                <?= $stage['stage_name']; ?>
                            </h3>

                            <div class="card-description">
                                <?= $stage['description']; ?>
                            </div>

                            <div class="stage-outcome">
                                <?= $stage['outcome']; ?>
                            </div>
                            <div>
                                <?= $stage['button']; ?>
                            </div>

                        </div>

                <?php
                    endforeach;
                endif;
                ?>
            </div>
        </div>
    </div>
<?php endif; ?>

</section>
</div>
<?php
get_footer();
?>