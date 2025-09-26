<script lang="ts" setup></script>

<template>
    <header id="main-header" class="main-header">
        <div class="main-header__wrapper">
            <div class="main-header__content">
                <div class="main-header__logo-hamburger-wrapper">
                    <button
                        aria-label="Открыть меню"
                        class="main-header__hamburger hamburger js-open-full-size-anchor-menu-btn"
                        type="button"
                    >
                        <span class="hamburger__content">
                            <span class="hamburger__part hamburger__part--top"></span>
                            <span
                                class="hamburger__part hamburger__part--middle hamburger__part--middle-top"
                            ></span>
                            <span
                                class="hamburger__part hamburger__part--middle hamburger__part--middle-bottom"
                            ></span>
                            <span class="hamburger__part hamburger__part--bottom"></span>
                        </span>
                    </button>

                    <a class="logo main-header__logo" href="/">
                        <img alt="" class="logo__image" height="" src="" width="" />
                    </a>
                </div>

                <nav>
                    <ul class="anchor-menu main-header__anchor-menu">
                        <li>
                            <a class="anchor-menu__item js-anchor-menu-item" href="#"> Элемент </a>
                        </li>
                    </ul>
                </nav>

                <div class="main-header__contacts">
                    <a class="contact" href="#"></a>

                    <a class="contact" href="" target="_blank"></a>
                </div>
            </div>
        </div>
    </header>
</template>
