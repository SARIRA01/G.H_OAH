import Reveal from "../common/Reveal";
import Button from "../common/Button";
import RoomCard from "../rooms/RoomCard";
import { FEATURED_ROOMS } from "../../data/rooms";

export default function FeaturedRooms() {
  return (
    <section className="section section--tight">
      <div className="container">
        <Reveal
          className="row row--between row--wrap"
          style={{ marginBottom: 34 }}
        >
          <div>
            <span className="eyebrow">Nos hébergements</span>
            <h2 style={{ margin: 0 }}>Chambres sélectionnées</h2>
          </div>
          <Button to="/rooms" variant="outline">
            Toutes les chambres
          </Button>
        </Reveal>

        <div className="grid grid--3">
          {FEATURED_ROOMS.map((room, index) => (
            <Reveal key={room.id} delay={index * 90}>
              <RoomCard room={room} />
            </Reveal>
          ))}
        </div>
      </div>
    </section>
  );
}
