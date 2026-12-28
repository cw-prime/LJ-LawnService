const menuButton = document.querySelector("#menu");
const navigation = document.querySelector("#nav");
function menu(open) {
  navigation.classList.toggle("open", open);
  menuButton.setAttribute("aria-expanded", String(open));
  menuButton.textContent = open ? "Close" : "Menu";
}
menuButton.onclick = () => menu(!navigation.classList.contains("open"));
navigation.onclick = () => menu(false);
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") menu(false);
});
function revealService() {
  const section = document.getElementById(location.hash.slice(1));
  if (section instanceof HTMLDetailsElement) section.open = true;
}
window.addEventListener("hashchange", revealService);
revealService();
document.querySelectorAll(".band a").forEach(
  (link) =>
    (link.onclick = () => {
      document.getElementById(link.hash.slice(1)).open = true;
    }),
);
const dialog = document.querySelector("dialog");
const video = dialog.querySelector("video");
document.querySelectorAll("[data-film]").forEach(
  (button) =>
    (button.onclick = () => {
      dialog.showModal();
      video.currentTime = 0;
      video.play().catch(() => {
        video.controls = true;
      });
    }),
);
dialog.querySelector("button").onclick = () => dialog.close();
dialog.onclose = () => video.pause();
