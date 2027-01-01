import api from "./axios";

export const contactApi = {
  send(payload) {
    return api.post("/contact", payload);
  },
};

export default contactApi;
