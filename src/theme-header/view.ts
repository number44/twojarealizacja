import { store, getContext, getElement } from "@wordpress/interactivity";

const { actions, callbacks } = store("theme-header", {
  actions: {
    handleSearchInput: (e: Event) => {
      const context = getContext<ContextI>();

      const input = e.target as HTMLInputElement;
      context.hideClearInput = input.value.length < 3;
    },
    handleClearSearchInput: (e: Event) => {
      e.preventDefault();
      const context = getContext<ContextI>();

      const searchInput = document.getElementById("search-input") as HTMLInputElement;
      searchInput.value = "";
      context.hideClearInput = true;
    },
    handleMobileNavToggle: () => {
      const context = getContext<ContextI>();

      context.mobileNavOpen = !context.mobileNavOpen;
    },
  },
  callbacks: {
    showResetInput: () => {
      const context = getContext<ContextI>();

      return !context.hideClearInput;
    },
    handleScroll: (e: Event) => {
      const { ref } = getElement();
      const header: HTMLElement | null = ref as HTMLElement;
      if (!header) return;
      // e.stopPropagation();
      let winScroll = document.body.scrollTop || document.documentElement.scrollTop;
      let height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      let scrolled = (winScroll / height) * 100;
      if (winScroll > 50) {
        header.classList.add("scrolled");
      } else {
        header.classList.remove("scrolled");
      }
    },
  },
});
interface ContextI {
  hideClearInput: boolean;
  mobileNavOpen: boolean;
}

function debounce<T extends (...args: any[]) => void>(func: T, delay: number): (...args: Parameters<T>) => void {
  let timerId: ReturnType<typeof setTimeout> | null;

  return function debounced(this: unknown, ...args: Parameters<T>): void {
    clearTimeout(timerId!);

    timerId = setTimeout(() => {
      func.apply(this, args);
    }, delay);
  };
}
