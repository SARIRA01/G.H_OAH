import { Route, Routes } from "react-router-dom";
import PublicLayout from "../layouts/PublicLayout";
import Home from "../pages/home/Home";
import Contact from "../pages/contact/Contact";
import Rooms from "../pages/rooms/Rooms";
import Blank from "../pages/Blank";

export default function AppRoutes() {
  return (
    <Routes>
      <Route element={<PublicLayout />}>
        <Route index element={<Home />} />
        <Route path="rooms" element={<Rooms />} />
        <Route path="rooms/:id" element={<Blank />} />
        <Route path="booking" element={<Blank />} />
        <Route path="about" element={<Blank />} />
        <Route path="contact" element={<Contact />} />
        <Route path="login" element={<Blank />} />
        <Route path="register" element={<Blank />} />
        <Route path="*" element={<Blank />} />
      </Route>
    </Routes>
  );
}
