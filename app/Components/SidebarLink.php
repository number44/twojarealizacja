<?php

namespace App\Components;

class SidebarLink
{
    public static function generate_sidebar_base_links($base)
    {
        ob_start();
        ?>
        <div class="base">
            <a href="<?php echo esc_url($base["url"] ?: "#") ?>" title="<?php echo $base["title"] ?: "BAZA UCZELNI WYŻSZYCH" ?>"
                class="sidebar-header">
                <h3>
                    <?= $base["title"] ?: "BAZA UCZELNI WYŁSZYCH" ?>
                </h3>
            </a>
            <a href="<?php echo esc_url($base["linkOne"]["url"] ?: "#") ?>"
                title="<?php echo $base["linkOne"]["text"] ?: "Szukam uczelni" ?>" class="sidebar-wyszukiwarka-link">
                <div class="left">
                    <svg width="32" height="28" viewBox="0 0 32 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_548_8800)">
                            <path d="M31.3346 11.3337H0.667969L16.0013 0.666992L31.3346 11.3337Z" stroke="#BB0B00"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M29.2882 23.333H2.71484" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path d="M31.3346 27.333H0.667969" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path d="M16 11.333V23.333" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                            </path>
                            <path d="M21.332 11.333V23.333" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path d="M26.668 11.333V23.333" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path d="M5.33203 11.333V23.333" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path d="M10.668 11.333V23.333" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </g>
                        <defs>
                            <clipPath id="clip0_548_8800">
                                <rect width="32" height="28" fill="white"></rect>
                            </clipPath>
                        </defs>
                    </svg>
                </div>

                <h2 class="text"><?= $base["linkOne"]["text"] ?: "Szukam uczelni" ?></h2>
                <svg class="sidebar-icon" width="8" height="16" viewBox="0 0 8 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M1.00176 15.0136C0.768108 15.0141 0.541672 14.9327 0.36176 14.7836C0.260501 14.6997 0.1768 14.5966 0.115448 14.4802C0.0540956 14.3639 0.0162993 14.2366 0.00422342 14.1056C-0.00785244 13.9746 0.00602958 13.8425 0.0450741 13.7169C0.0841185 13.5913 0.147558 13.4747 0.23176 13.3736L4.71176 8.01361L0.39176 2.64361C0.308694 2.54132 0.246663 2.42363 0.209231 2.29729C0.171799 2.17095 0.159705 2.03846 0.173645 1.90743C0.187584 1.7764 0.227281 1.64942 0.290454 1.53378C0.353628 1.41815 0.439033 1.31614 0.54176 1.23361C0.645226 1.14258 0.766392 1.07391 0.897654 1.03192C1.02892 0.98993 1.16744 0.975527 1.30453 0.989611C1.44163 1.0037 1.57433 1.04597 1.69431 1.11377C1.81429 1.18157 1.91897 1.27344 2.00176 1.38361L6.83176 7.38361C6.97884 7.56255 7.05925 7.78699 7.05925 8.01861C7.05925 8.25024 6.97884 8.47468 6.83176 8.65361L1.83176 14.6536C1.73144 14.7746 1.60401 14.8703 1.4598 14.9328C1.31559 14.9954 1.15867 15.0231 1.00176 15.0136Z"
                        fill="#BB0B00"></path>
                </svg>
            </a>
            <a href="<?php echo esc_url($base["linkTwo"]["url"] ?: "#") ?>"
                title="<?php echo $base["linkTwo"]["text"] ?: "Szukam uczelni" ?>" class="sidebar-wyszukiwarka-link">
                <div class="left">
                    <svg width="36" height="32" viewBox="0 0 36 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_566_8237)">
                            <path
                                d="M34.1025 6.5459H1.8975C1.2675 6.5459 0.75 7.05499 0.75 7.68044V30.1314C0.75 30.7568 1.2675 31.2732 1.8975 31.2732H34.095C34.725 31.2732 35.2425 30.7568 35.2425 30.1314V7.68044C35.2425 7.05499 34.725 6.5459 34.095 6.5459H34.1025Z"
                                stroke="#BB0B00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path
                                d="M12 6.30572V2.96027C12 1.73118 13.08 0.727539 14.4 0.727539H21.6C22.92 0.727539 24 1.73118 24 2.96027V6.30572"
                                stroke="#BB0B00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M35.25 18.9092H0.75" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path d="M15.75 14.5459H20.25" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </g>
                        <defs>
                            <clipPath id="clip0_566_8237">
                                <rect width="36" height="32" fill="white"></rect>
                            </clipPath>
                        </defs>
                    </svg>
                </div>

                <h2 class="text"><?= $base["linkTwo"]["text"] ?: "Szukam zawodu" ?></h2>
                <svg class="sidebar-icon" width="8" height="16" viewBox="0 0 8 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M1.00176 15.0136C0.768108 15.0141 0.541672 14.9327 0.36176 14.7836C0.260501 14.6997 0.1768 14.5966 0.115448 14.4802C0.0540956 14.3639 0.0162993 14.2366 0.00422342 14.1056C-0.00785244 13.9746 0.00602958 13.8425 0.0450741 13.7169C0.0841185 13.5913 0.147558 13.4747 0.23176 13.3736L4.71176 8.01361L0.39176 2.64361C0.308694 2.54132 0.246663 2.42363 0.209231 2.29729C0.171799 2.17095 0.159705 2.03846 0.173645 1.90743C0.187584 1.7764 0.227281 1.64942 0.290454 1.53378C0.353628 1.41815 0.439033 1.31614 0.54176 1.23361C0.645226 1.14258 0.766392 1.07391 0.897654 1.03192C1.02892 0.98993 1.16744 0.975527 1.30453 0.989611C1.44163 1.0037 1.57433 1.04597 1.69431 1.11377C1.81429 1.18157 1.91897 1.27344 2.00176 1.38361L6.83176 7.38361C6.97884 7.56255 7.05925 7.78699 7.05925 8.01861C7.05925 8.25024 6.97884 8.47468 6.83176 8.65361L1.83176 14.6536C1.73144 14.7746 1.60401 14.8703 1.4598 14.9328C1.31559 14.9954 1.15867 15.0231 1.00176 15.0136Z"
                        fill="#BB0B00"></path>
                </svg>
            </a>
            <a href="<?php echo esc_url($base["linkThree"]["url"] ?: "#") ?>"
                title="<?php echo $base["linkThree"]["text"] ?: "Szukam uczelni" ?>" class="sidebar-wyszukiwarka-link">
                <div class="left">
                    <svg width="36" height="30" viewBox="0 0 36 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_566_8248)">
                            <path d="M33.75 10.5L17.25 0.75L0.75 10.5L17.25 20.25L33.75 10.5Z" stroke="#BB0B00" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M34.0195 10.5898V21.8398" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path
                                d="M33.75 24.75C34.5784 24.75 35.25 24.0784 35.25 23.25C35.25 22.4216 34.5784 21.75 33.75 21.75C32.9216 21.75 32.25 22.4216 32.25 23.25C32.25 24.0784 32.9216 24.75 33.75 24.75Z"
                                stroke="#BB0B00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M27 27.0898V15.0898" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path d="M7.5 15.0898V27.0898" stroke="#BB0B00" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path d="M7.5 27C7.5 27 11.43 29.25 17.25 29.25C23.07 29.25 27 27 27 27" stroke="#BB0B00"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                        <defs>
                            <clipPath id="clip0_566_8248">
                                <rect width="36" height="30" fill="white"></rect>
                            </clipPath>
                        </defs>
                    </svg>
                </div>

                <h2 class="text"><?= $base["linkThree"]["text"] ?: "Szukam kierunku" ?></h2>
                <svg class="sidebar-icon" width="8" height="16" viewBox="0 0 8 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M1.00176 15.0136C0.768108 15.0141 0.541672 14.9327 0.36176 14.7836C0.260501 14.6997 0.1768 14.5966 0.115448 14.4802C0.0540956 14.3639 0.0162993 14.2366 0.00422342 14.1056C-0.00785244 13.9746 0.00602958 13.8425 0.0450741 13.7169C0.0841185 13.5913 0.147558 13.4747 0.23176 13.3736L4.71176 8.01361L0.39176 2.64361C0.308694 2.54132 0.246663 2.42363 0.209231 2.29729C0.171799 2.17095 0.159705 2.03846 0.173645 1.90743C0.187584 1.7764 0.227281 1.64942 0.290454 1.53378C0.353628 1.41815 0.439033 1.31614 0.54176 1.23361C0.645226 1.14258 0.766392 1.07391 0.897654 1.03192C1.02892 0.98993 1.16744 0.975527 1.30453 0.989611C1.44163 1.0037 1.57433 1.04597 1.69431 1.11377C1.81429 1.18157 1.91897 1.27344 2.00176 1.38361L6.83176 7.38361C6.97884 7.56255 7.05925 7.78699 7.05925 8.01861C7.05925 8.25024 6.97884 8.47468 6.83176 8.65361L1.83176 14.6536C1.73144 14.7746 1.60401 14.8703 1.4598 14.9328C1.31559 14.9954 1.15867 15.0231 1.00176 15.0136Z"
                        fill="#BB0B00"></path>
                </svg>
            </a>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;

    }
}