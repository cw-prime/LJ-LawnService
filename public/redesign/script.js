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

const preference = matchMedia("(prefers-reduced-motion: reduce)");
const motionButton = document.querySelector(".motion");
const mower = document.querySelector(".mower");
const band = document.querySelector(".band");
const separator = band.querySelector("svg").cloneNode(true);
separator.classList.add("separator");
band.append(separator);
// A second pass keeps the strip continuous. Only the first is in the tab order.
const repeat = band.cloneNode(true);
repeat.setAttribute("aria-hidden", "true");
repeat.querySelectorAll("a").forEach((link) => {
  link.tabIndex = -1;
  link.onclick = () => (document.querySelector(link.hash).open = true);
});
band.after(repeat);

let paused = false;
let onScreen = false;
function syncMotion() {
  const enabled = !preference.matches;
  const stopped = paused || !onScreen || dialog.open || document.hidden;
  document.body.classList.toggle("moving", enabled);
  document.body.classList.toggle("paused", stopped);
  motionButton.hidden = !enabled;
  motionButton.title = paused ? "Resume animations" : "Pause animations";
  motionButton.setAttribute("aria-label", motionButton.title);
  if (!enabled || stopped) {
    mower.pause();
    if (!enabled && mower.hasAttribute("src")) {
      mower.removeAttribute("src");
      mower.load();
    }
    return;
  }
  if (!mower.hasAttribute("src")) mower.src = mower.dataset.src;
  mower.play().catch(() => {
    /* The still stays visible when autoplay is blocked. */
  });
}
motionButton.onclick = () => {
  paused = !paused;
  syncMotion();
};
preference.addEventListener("change", syncMotion);
document.addEventListener("visibilitychange", syncMotion);
new MutationObserver(syncMotion).observe(dialog, {
  attributes: true,
  attributeFilter: ["open"],
});
new IntersectionObserver(
  ([entry]) => {
    onScreen = entry.isIntersecting;
    syncMotion();
  },
  { rootMargin: "100px 0px" },
).observe(document.querySelector(".hero"));
const story = new IntersectionObserver(
  ([entry]) => {
    if (!entry.isIntersecting) return;
    if (!paused && !preference.matches) entry.target.classList.add("arrive");
    story.disconnect();
  },
  { threshold: 0.2 },
);
story.observe(document.querySelector(".still"));
syncMotion();
