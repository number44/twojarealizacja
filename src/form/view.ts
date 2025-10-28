/**
 * WordPress dependencies
 */
import { store, getContext, getElement } from "@wordpress/interactivity";

type ServerState = {
  state: {
    scrollPosition: number;
  };
};

type ContextI = {
  isOpen: boolean;
};

const storeDef = {
  state: {},
  actions: {
    handleScroll: () => {
      const setScrollPosition = () => (state.scrollPosition = window.scrollY);
      setScrollPosition();
    },
  },
  callbacks: {
    isNavScrolled: () => {
      if (state.scrollPosition > 50) {
        return true;
      }
      return false;
    },
  },
};

type Store = ServerState & typeof storeDef;

const { state, actions, callbacks } = store<Store>("daniel", storeDef);

const throttle = <T extends unknown[]>(callback: (...args: T) => void, delay: number) => {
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
