import { store, getContext } from "@wordpress/interactivity";

type ServerState = {};

type ContextI = {};

const storeDef = {
  state: {},
  actions: {},
  callbacks: {},
};

type Store = ServerState & typeof storeDef;

const { state } = store<Store>("block-starter", storeDef);
