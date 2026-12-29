const menuButton = document.querySelector("#menu");
const navigation = document.querySelector("#nav");
function menu(open) {
  navigation.classList.toggle("open", open);
  menuButton.setAttribute("aria-expanded", String(open));
  menuButton.textContent = open ? "Close" : "Menu";
}
menuButton.onclick = () => {
  const open = !navigation.classList.contains("open");
  menu(open);
  if (open) navigation.querySelector("a").focus({ preventScroll: true });
};
document.addEventListener("click", (event) => {
  if (!menuButton.contains(event.target)) menu(false);
});
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape" && navigation.classList.contains("open")) {
    menu(false);
    menuButton.focus();
  }
});
document.querySelectorAll("[data-position]").forEach((link) => {
  const form = document.querySelector("form#apply");
  if (!form) return;
  link.addEventListener("click", (event) => {
    event.preventDefault();
    form.elements.role.value = link.dataset.position;
    form.scrollIntoView({ block: "start" });
    form.elements.full_name.focus({ preventScroll: true });
  });
});
