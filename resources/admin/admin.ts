// resources/index.ts

// The imported 'styles' variable will now be the compiled CSS string
import "../style.css";

function init(): void {
  // Use an explicit type assertion (as NodeListOf<HTMLElement>) or type parameter
  // to specify the type of elements in the NodeList, since they are treated as
  // potential targets for setAttribute and querySelector.
  const scrollers: NodeListOf<HTMLElement> =
    document.querySelectorAll(".scroller");

  // If a user hasn't opted in for reduced motion, then we add the animation
  if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    addAnimation(scrollers);
  }
}

function addAnimation(scrollers: NodeListOf<HTMLElement>): void {
  scrollers.forEach((scroller: HTMLElement) => {
    // add data-animated="true" to every `.scroller` on the page
    scroller.setAttribute("data-animated", "true");

    // Make an array from the elements within `.scroller-inner`
    // We use 'Element' as a general type for the result of querySelector,
    // which is then cast/checked to be an HTMLElement when necessary.
    const scrollerInner = scroller.querySelector(".scroller__inner");

    // Type checking: ensure scrollerInner is not null before proceeding
    if (scrollerInner instanceof HTMLElement) {
      // Get children and cast to an Array of HTMLElements for safer iteration
      const scrollerContent: HTMLElement[] = Array.from(
        scrollerInner.children
      ) as HTMLElement[];

      // For each item in the array, clone it
      // add aria-hidden to it
      // add it into the `.scroller-inner`
      scrollerContent.forEach((item: HTMLElement) => {
        // cloneNode(true) returns a Node, which is then cast to HTMLElement
        const duplicatedItem: HTMLElement = item.cloneNode(true) as HTMLElement;
        duplicatedItem.setAttribute("aria-hidden", "true");
        scrollerInner.appendChild(duplicatedItem);
      });
    }
    // NOTE: A robust implementation might include error handling if scrollerInner is null
  });
}
document.addEventListener("DOMContentLoaded", init);

init();
