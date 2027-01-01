import api from "./axios";

export const roomApi = {
  getRooms() {
    return api.get("/rooms").then((response) => response.data);
  },

  getRoomTypes() {
    return api.get("/room-types").then((response) => response.data);
  },

  getRoom(id) {
    return api.get(`/rooms/${id}`).then((response) => response.data);
  },
};

export default roomApi;
