/**
 * WordPress dependencies
 */
import { store, getContext, getElement } from "@wordpress/interactivity";

type ServerState = {
  state: {
    scrollPosition: number;
    scrollPositionPercentage: number;
    isModalOpen: boolean;
    isMobileMenuOpen: boolean;
  };
};

type ContextI = {
  isOpen: boolean;
};

const storeDef = {
  state: {},
  actions: {
    init: () => {
      const { ref } = getElement();
      if (!ref) return;
      const elem: HTMLElement | null = ref;
      if (!elem) return;

      const winScroll =
        document.body.scrollTop || document.documentElement.scrollTop;
      const height =
        document.documentElement.scrollHeight -
        document.documentElement.clientHeight;
      const scrolledPercentage = (winScroll / height) * 100;
      state.scrollPosition = winScroll;
      state.scrollPositionPercentage = scrolledPercentage;

      const progressElement: HTMLElement | null =
        elem.querySelector(".progress");
      if (progressElement) {
        progressElement.style.width = `${scrolledPercentage}%`;
      }
    },
    handleScroll: () => {
      const { ref } = getElement();
      if (!ref) return;
      const elem: HTMLElement | null = ref;
      if (!elem) return;
      // throttledScrollHandler();
      const winScroll =
        document.body.scrollTop || document.documentElement.scrollTop;
      const height =
        document.documentElement.scrollHeight -
        document.documentElement.clientHeight;
      const scrolledPercentage = (winScroll / height) * 100;
      state.scrollPosition = winScroll;
      state.scrollPositionPercentage = scrolledPercentage;

      const progressElement: HTMLElement | null =
        elem.querySelector(".progress");
      if (progressElement) {
        progressElement.style.width = `${scrolledPercentage}%`;
      }
    },

    openMobileMenu: () => {
      state.isMobileMenuOpen = true;
      console.log("Modal opened!");
    },
    // NEW: Action to close the modal
    closeMobileMenu: () => {
      state.isMobileMenuOpen = false;
      console.log("Modal closed!");
    },

    openModal: () => {
      state.isModalOpen = true;
      console.log("Modal opened!");
    },
    // NEW: Action to close the modal
    closeModal: () => {
      state.isModalOpen = false;
      console.log("Modal closed!");
    },
  },
  callbacks: {
    isNavScrolled: () => {
      if (state.scrollPosition > 50) {
        return true;
      }
      return false;
    },
    progress: () => {
      console.log("wpApiSettings", wpApiSettings);
      console.log("wpApiSettings", JSON.parse(JSON.stringify(wpApiSettings)));
      const { ref } = getElement();
      if (!ref) return;
      const elem: HTMLElement | null = ref;
      if (!elem) return;

      elem.style.width = `${state.scrollPositionPercentage}%`;
      console.log("elem", elem);
    },
    scrollHandlerLogic: () => {},
    isLinkActive: () => {
      const { ref } = getElement();
      if (!ref) return;
      const elem: HTMLElement | null = ref;
      if (!elem) return;
      return true;
    },
  },
};

type Store = ServerState & typeof storeDef;

const { state, actions, callbacks } = store<Store>("daniel", storeDef);

const throttle = <T extends unknown[]>(
  callback: (...args: T) => void,
  delay: number
) => {
  let isWaiting = false;

  return (...args: T) => {
    if (isWaiting) {
      return;
    }

    callback(...args);
    isWaiting = true;
    setTimeout(() => {
      isWaiting = false;
    }, delay);
  };
};
const scrollHandlerLogic = () => {
  const winScroll =
    document.body.scrollTop || document.documentElement.scrollTop;
  const height =
    document.documentElement.scrollHeight -
    document.documentElement.clientHeight;
  const scrolledPercentage = (winScroll / height) * 100;
  state.scrollPosition = winScroll;
  state.scrollPositionPercentage = scrolledPercentage;
};

const throttledScrollHandler = throttle(scrollHandlerLogic, 100);
