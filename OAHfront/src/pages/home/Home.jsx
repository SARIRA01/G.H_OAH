import Hero from "../../components/home/Hero";
import Intro from "../../components/home/Intro";
import FeaturedRooms from "../../components/home/FeaturedRooms";
import Experience from "../../components/home/Experience";
import Services from "../../components/home/Services";
import BookingTeaser from "../../components/home/BookingTeaser";
import Testimonials from "../../components/home/Testimonials";
import FinalCta from "../../components/home/FinalCta";
import "../../components/home/Home.css";

export default function Home() {
  return (
    <div className="home">
      <Hero />
      <Intro />
      <FeaturedRooms />
      <Experience />
      <Services />
      <BookingTeaser />
      <Testimonials />
      <FinalCta />
    </div>
  );
}
