import axios from "axios";

const BASE_URL = "/api";

export const generateWorkout = (data) =>
  axios.post(`${BASE_URL}/workout.php`, data);

export const generateDiet = (data) =>
  axios.post(`${BASE_URL}/diet.php`, data);

export const getTips = (data) =>
  axios.post(`${BASE_URL}/tips.php`, data);

export const sendChat = (message) =>
  axios.post(`${BASE_URL}/chat.php`, { message });
