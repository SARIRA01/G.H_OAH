import "./RoomCard.css";

export default function RoomCard({ room }) {
  return (
    <article className="room-card card">
      <div className="room-card__media" />
      <div className="room-card__body">
        <h3>{room.typeName}</h3>
      </div>
    </article>
  );
}
