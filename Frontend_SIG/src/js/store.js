import { createStore } from 'framework7';

export default createStore({
  state: {
    locations: [],
  },
  getters: {
    locations({ state }) {
      return state.locations;
    },
  },
  actions: {
    setLocations({ state }, locations) {
      state.locations = locations;
    },
  },
});
