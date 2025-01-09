import './bootstrap';
import {Fancybox} from "@fancyapps/ui"
import "@fancyapps/ui/dist/fancybox/fancybox.css"

document.addEventListener("turbo:load", () => {
    Fancybox.bind("[data-fancybox]", {});
})
document.addEventListener("DOMContentLoaded", () => {
    Fancybox.bind("[data-fancybox]", {});
})
window.copyText = function(btn) {
    navigator.clipboard.writeText(btn.dataset.text)
}
