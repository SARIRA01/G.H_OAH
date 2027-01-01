import { useEffect, useState } from "react";
import roomApi from "../../api/roomApi";
import { formatPrice } from "../../utils/formatPrice";
import "./Rooms.css";

const STATUS = {
  active: ["Disponible", "success"],
  maintenance: ["Maintenance", "warning"],
  inactive: ["Indisponible", "muted"],
};

export default function Rooms() {
  const [rooms, setRooms] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    let active = true;

    roomApi
      .getRooms()
      .then((data) => {
        if (active) setRooms(Array.isArray(data) ? data : []);
      })
      .catch(() => {
        if (active) {
          setError(
            "Impossible de charger les chambres. Vérifiez que le serveur est lancé."
          );
        }
      })
      .finally(() => {
        if (active) setLoading(false);
      });

    return () => {
      active = false;
    };
  }, []);

  return (
    <section className="rooms-page">
      <div className="container">
        <div className="rooms-page__head">
          <h1>Chambres &amp; Suites</h1>
          <p className="lead">
            Découvrez nos chambres et leurs tarifs.
          </p>
        </div>

        {loading ? (
          <p className="rooms-page__state">Chargement des chambres…</p>
        ) : error ? (
          <p className="rooms-page__state rooms-page__state--error">{error}</p>
        ) : rooms.length === 0 ? (
          <p className="rooms-page__state">
            Aucune chambre disponible pour le moment.
          </p>
        ) : (
          <div className="rooms-grid">
            {rooms.map((room) => {
              const type = room.room_type || room.roomType || {};
              const [statusLabel, tone] = STATUS[room.status] || [
                room.status || "—",
                "muted",
              ];

              return (
                <article className="room-item" key={room.id}>
                  <div className="room-item__top">
                    <div>
                      <span className="room-item__number">
                        Chambre {room.number}
                      </span>
                      <h2>{type.name || "Chambre"}</h2>
                    </div>
                    <span className={`badge badge--${tone}`}>
                      {statusLabel}
                    </span>
                  </div>

                  {type.description && (
                    <p className="room-item__desc">{type.description}</p>
                  )}

                  <div className="room-item__meta">
                    <span className="room-item__price">
                      {formatPrice(type.price_per_night)}
                      <small>/ nuit</small>
                    </span>
                    <span className="room-item__capacity">
                      {type.capacity ?? "—"} pers. · Étage {room.floor}
                    </span>
                  </div>
                </article>
              );
            })}
          </div>
        )}
      </div>
    </section>
  );
}
