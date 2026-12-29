const estate = document.querySelector(".still img").src;
document.documentElement.style.setProperty(
  "--estate-photo",
  'url("' + estate + '")',
);
document
  .querySelectorAll("[data-estate]")
  .forEach((image) => (image.src = estate));
const front = document.querySelector("#front");
const reel = document.querySelector("[data-reel]");
reel.poster = video.poster;
reel.src = video.src;

function showPage() {
  const [, slug, selection] = location.hash.split("/");
  const next = document.getElementById("view-" + slug) || front;
  document.querySelectorAll("main").forEach((section) => {
    section.hidden = section !== next;
    if (section.hidden)
      section.querySelectorAll("video").forEach((el) => el.pause());
  });
  document.querySelectorAll("#nav a").forEach((a) => {
    if (a.hash === "#/" + slug) a.setAttribute("aria-current", "page");
    else a.removeAttribute("aria-current");
  });
  menu(false);
  document.title =
    (slug ? slug[0].toUpperCase() + slug.slice(1) + " | " : "") +
    "Lawrence Jackson Lawn Service";
  if (slug === "contact") {
    document.querySelector("#service").value =
      selection && selection !== "quote" ? selection : "";
  }
  const anchor = document.getElementById(location.hash.slice(1));
  if (anchor && front.contains(anchor))
    anchor.scrollIntoView({ behavior: "instant" });
  else if (selection && slug === "contact")
    document
      .querySelector("#view-contact form")
      .scrollIntoView({ behavior: "instant" });
  else window.scrollTo({ top: 0, behavior: "instant" });
}
window.addEventListener("hashchange", showPage);
document
  .querySelector("footer [href='#home']")
  .addEventListener("click", (event) => {
    event.preventDefault();
    window.scrollTo({ top: 0 });
  });
document.querySelectorAll("a[href^='#/']").forEach((link) => {
  link.addEventListener("click", () => {
    if (location.hash === link.hash) showPage();
  });
});
document.querySelectorAll(".inside form").forEach((form) => {
  form.addEventListener("submit", (event) => {
    event.preventDefault();
    let result = form.querySelector("output");
    if (!result) {
      result = document.createElement("output");
      result.setAttribute("role", "status");
      form.append(result);
    }
    form.reset();
    result.textContent = "Preview complete. Nothing was sent or saved.";
    result.scrollIntoView({ block: "nearest" });
  });
  form.addEventListener("input", () => form.querySelector("output")?.remove());
});
showPage();

// Sample account actions are only in memory. No client or API is contacted.
const example = document.getElementById("view-dashboard");
const findExample = (id) => example.querySelector("#" + id);
const times = findExample("visit-select");
function openVisitPanel(panel) {
  for (const [id, button] of [
    ["visit-dates", "change-visit"],
    ["confirm-cancel", "cancel-visit"],
  ]) {
    findExample(id).hidden = panel !== id;
    findExample(button).setAttribute("aria-expanded", String(panel === id));
  }
}
function updateVisit(canceled) {
  openVisitPanel(null);
  const when = times.value;
  findExample("next-day").textContent = canceled
    ? "—"
    : when.split(" · ")[0].split(", ")[1];
  findExample("visit-status").textContent = canceled ? "Canceled" : "Confirmed";
  findExample("visit-line").textContent = canceled
    ? "Your sample visit was canceled."
    : when + " · Clayton, MO";
  example.querySelector(".visit-tools").hidden = canceled;
  findExample("reset-visit").hidden = !canceled;
}
findExample("change-visit").onclick = () => {
  openVisitPanel(findExample("visit-dates").hidden ? "visit-dates" : null);
  if (!findExample("visit-dates").hidden) times.focus();
};
findExample("cancel-visit").onclick = () => {
  openVisitPanel(
    findExample("confirm-cancel").hidden ? "confirm-cancel" : null,
  );
  if (!findExample("confirm-cancel").hidden) findExample("cancel-no").focus();
};
findExample("cancel-no").onclick = () => {
  openVisitPanel(null);
  findExample("cancel-visit").focus();
};
findExample("save-visit").onclick = () => {
  updateVisit(false);
  findExample("change-visit").focus();
};
findExample("cancel-yes").onclick = () => {
  updateVisit(true);
  findExample("reset-visit").focus();
};
function resetExample() {
  times.selectedIndex = 0;
  updateVisit(false);
}
findExample("reset-visit").onclick = () => {
  resetExample();
  findExample("change-visit").focus();
};
example.querySelector(".welcome a").addEventListener("click", resetExample);
