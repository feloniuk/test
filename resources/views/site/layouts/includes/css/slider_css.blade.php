<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"
/>
<style>
    .slider-section {
        padding: 0.25rem 0.25rem;
        /*background-color: #0a6aa1;*/
        /* max-width: 1440px; */
        height: fit-content;
        margin: 0 auto;
        display: flex;
        flex-direction: row;
        justify-content: center;
        align-items: top;
        column-gap: 0.25rem;
        row-gap: .25rem;
        /* margin-left: 2.5%;
        margin-right: 2.5%; */
        aspect-ratio: 16/3;

    }
    .swiper.custom-style, .promos-wrapper {
        width: unset;
    }

    .promos-wrapper {
        height: 100%;
        box-sizing: border-box;
        max-width: 32%;
        /* min-height: 360px; */
        /* flex-grow: 3; */
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    /*Slider*/
    .swiper.custom-style {
        flex-grow: 8;
        width: 70%;
        height: 100%;
        /* max-width: 1440px; */
        min-width: 0;
        min-height: 324px;
    }

    .swiper-wrapper {
        height: 100%;
    }

    .swiper-slide {
        height: 100%;
        /*background: #fff;*/
        /*display: flex;*/
        /*justify-content: center;*/
        /*align-items: center;*/
    }
    .swiper.custom-style .swiper-slide {
        position: relative;
        overflow: hidden;
    }
    .swiper.custom-style .swiper-slide img {


    }
    .slider-content-box a {
        opacity: 0.8;
        max-width: 140px;
        padding: 0.5rem .5rem;
        text-align: center;
        color: inherit;
        text-decoration: inherit;
    }
    .slider-content-box p {
        min-width: 300px;
        text-align: justify;
    }
    .slider-content-box {
        text-align: start;
        max-width: 50%;
        padding: 1rem 0.5rem;
        width: fit-content;
        height: fit-content;
        min-width: 100px;
        min-height: 100px;
        /*background-color: #0ad028;*/
        /* z-index: 9999; */
        position: absolute;
        top: 50%;
        {{ languageDirection() == 'ltr' ? 'left' : 'right' }}: {{ languageDirection() == 'ltr' ? '30%' : '0' }};
        display: flex;
        gap: 1.5rem;
        flex-direction: column;
        transform: translate(-50%, -50%);
    }
    .pagination-box {
        width: fit-content;
        height: fit-content;
        z-index: 9;
        position: absolute;
        top: 80%;
        right: 15%;
        display: flex;
        gap: 50px;
        flex-direction: row;
        transform: translateY(-50%);
    }
    .swiper-button-custom-prev,
    .swiper-button-custom-next {
        z-index: 9;
        /*position: absolute;*/
        /*top: 80%;*/
        transform: translateY(-50%);
        background-color: rgba(0, 0, 0, 0.5);
        color: #ffffff;
        padding: 10px 15px;
        cursor: pointer;
    }

    .swiper-horizontal>.swiper-pagination-bullets.swiper-pagination-bullets-dynamic, .swiper-pagination-horizontal.swiper-pagination-bullets.swiper-pagination-bullets-dynamic {
        background-color: #23242b;
        opacity: 0.6;
    }
    .swiper-horizontal>.swiper-pagination-bullets.swiper-pagination-bullets-dynamic .swiper-pagination-bullet, .swiper-pagination-horizontal.swiper-pagination-bullets.swiper-pagination-bullets-dynamic .swiper-pagination-bullet{
        background-color: var(--primary-color);
        opacity: 0.8;
    }
    .swiper-pagination-bullet {
        background-color: #888888;
        opacity: 1;
    }


    .swiper-pagination-bullet-active {

    }

    /*end Slider*/



    /*right TOP side box*/
    .wavy-background {
        z-index: -1;
        min-width: 100%;
        /*transform: translateY(-10%);*/
    }

    .wavy-background svg{
        width: 160%;
        z-index: -1;
        transform: translateY(-10%);
        transition: transform 0.3s ease-out;
    }
    .right_top_sidebox {
        margin-bottom: .25rem;
        position: relative;
        z-index: 10;
        background-color: transparent;
        width: 100%;
        min-height: 170px;
        height: 50%;
        border: rgb(44, 44, 44) 10px solid;
        outline-offset: -5px;
        outline: dashed {{ $right_top_sidebox->border_color ?? "black" }} 2px;
    }
    .right_top_sidebox .right_top_background {
        z-index: 9;
        position: absolute;
        top: 50%;
        left: 50%;
        width: 90%;
        transform: translate(-50%, -50%);
    }
    .inner-wrapper {
        padding: 1rem 2.5rem;
        position: relative;
        display: flex;
        gap: .5rem;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }
    .inner-wrapper .right-top-description{
        display: flex;
    }
    .register_button {
        margin-bottom: .5rem;
        margin-top: .5rem;
    }
    /*end right TOP side box*/





    /*right BOTTOM side box*/
    .right_bottom_sidebox {
        /*background-color: #9e1ba8;*/
        width: 100%;
        min-height: 150px;
        height: 50%;
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        justify-content: space-between;
        align-content: center;
    }
    .right_bottom_sidebox_text {
        min-width: 45%;
        flex-grow: 3;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: start;
        padding-left: 1rem;
    }
    .right_bottom_sidebox_text-title{

    }
    .right_bottom_sidebox_text-description{
        text-align: start;
        max-width: 95%;
    }
    .right_bottom_sidebox_link{
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-grow: 2;
        flex-shrink: 1;
        max-height: 50%;
        padding: 0.5rem 0.25rem
    }
    .right_bottom_sidebox_link_image-wrapper{
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .right_bottom_sidebox_link_image{
        max-width: 300px;
    }
    .right_bottom_sidebox_side_text{

    }
    /*end right BOTTOM side box*/

    @media (max-width: 1024px) {
        .wavy-background svg{
            min-width: 120%;
            z-index: -1;
            /*transform: translateY(-10%);*/
            transition: transform 0.3s ease-out;
        }
        /*general*/
        .slider-section {
            flex-direction: column;
        }
        .swiper.custom-style, .promos-wrapper {
            flex-grow: 1;
        }

        /*end general*/


        .swiper.custom-style {
            width: 100%;
            /*min-height: 420px;*/
        }
        .promos-wrapper {
            max-width: 100%;
            flex-direction: row;
            flex-wrap: nowrap;
            width: 100%;
            gap: 0.25rem;
        }
        .inner-wrapper .right-top-description{
            display: none;
        }
        .right_top_sidebox {
            width: 50%;
            height: 100%;
            min-height: 140px;
        }
        .right_bottom_sidebox {
            min-height: 140px;
            width: 50%;
            height: 100%;
        }
    }

    @media (max-width: 768px) {
        .right_bottom_sidebox .image-wrapper {
            max-width: 10rem;
        }
        .right_top_sidebox {
            margin-bottom: 0;
        }
        .swiper.custom-style {
            width: 100%;
            flex-grow: 1;
            min-height: 200px;
        }
        .swiper.custom-style, .promos-wrapper {
            flex-grow: 0;
        }
        .pagination-box {
            gap: 25px;
        }
        .slider-section {
            flex-direction: column;
            gap: .25rem;
            aspect-ratio: 16/9;
        }

        .swiper.custom-style, .promos-wrapper {
            /*max-width: 100%;*/
        }

        .slider-content-box {
            top: 40%;
        }

        .swiper.custom-style {
            /*min-height: 300px;*/
        }

        .promos-wrapper {
            display:none;
        }
        .right_top_sidebox {
            width: 100%;
            height: 50%;
        }
        .right_bottom_sidebox {
            width: 100%;
            height: 50%;
        }
        .inner-wrapper .right-top-description{
            display: none;
        }
    }


    .animated-button{
        background-color: #F37012;
        background: linear-gradient(-45deg,#ff6e26,#ff6e26, #4bff00, #ff6e26,#ff6e26,#ff6e26);
        background-size: 400% 400% !important;
        animation-name:btn-transfusion;
        animation-duration: 3s;
        animation-iteration-count: infinite;
        border-radius: 7px;
    }
    @keyframes btn-transfusion {
        0% {
            background-position: 0 0;
        }
        100% {
            background-position: 100% 100%;
        }
    }

</style>
