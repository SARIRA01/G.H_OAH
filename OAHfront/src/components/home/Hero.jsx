import { useState } from "react";
import { useNavigate } from "react-router-dom";
import { HERO_IMAGES } from "../../config/hotel";
import { addDays, todayISO } from "../../utils/formatDate";
import Button from "../common/Button";
import Icon from "../common/Icon";

export default function Hero() {
  const navigate = useNavigate();
  const [search, setSearch] = useState({
    checkIn: addDays(todayISO(), 1),
    checkOut: addDays(todayISO(), 4),
    guests: "2",
  });

  const handleSearch = (event) => {
    event.preventDefault();
    navigate(
      `/booking?checkIn=${search.checkIn}&checkOut=${search.checkOut}&guests=${search.guests}`
    );
  };

  return (
    <section className="hero">
      <div
        className="hero__bg active"
        style={{ backgroundImage: `url(${HERO_IMAGES[0]})` }}
      />
      <div className="hero__overlay" />

      <div className="container hero__content">
        <h1>
          Bien plus qu'un séjour
          <br />
          <em>une expérience d'exception</em>
        </h1>
        <p className="lead">
          Découvrez nos établissements et profitez d'une hospitalité pensée
          dans les moindres détails
        </p>

        <div className="hero__cta">
          <Button to="/booking" icon={<Icon name="calendar" size={17} />}>
            Réserver mon séjour
          </Button>
          <Button to="/rooms" variant="outline">
            Explorer les chambres
          </Button>
        </div>

        <p className="hero__note">
          Un service attentionné, à chaque instant
        </p>

        <form className="hero-search" onSubmit={handleSearch}>
          <div className="field">
            <label htmlFor="hero-checkin">Arrivée</label>
            <input
              id="hero-checkin"
              type="date"
              className="input"
              value={search.checkIn}
              onChange={(event) =>
                setSearch({ ...search, checkIn: event.target.value })
              }
            />
          </div>
          <div className="field">
            <label htmlFor="hero-checkout">Départ</label>
            <input
              id="hero-checkout"
              type="date"
              className="input"
              value={search.checkOut}
              onChange={(event) =>
                setSearch({ ...search, checkOut: event.target.value })
              }
            />
          </div>
          <div className="field">
            <label htmlFor="hero-guests">Voyageurs</label>
            <select
              id="hero-guests"
              className="select"
              value={search.guests}
              onChange={(event) =>
                setSearch({ ...search, guests: event.target.value })
              }
            >
              <option value="1">1 personne</option>
              <option value="2">2 personnes</option>
              <option value="3">3 personnes</option>
              <option value="4">4 personnes</option>
            </select>
          </div>
          <button type="submit" className="btn btn--gold">
            <Icon name="search" size={16} />
            Vérifier
          </button>
        </form>
      </div>
    </section>
  );
}
