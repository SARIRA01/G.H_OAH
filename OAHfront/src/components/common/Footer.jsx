import { useState } from "react";
import { Link } from "react-router-dom";
import { HOTEL } from "../../config/hotel";
import Icon from "./Icon";
import OahLogo from "./OahLogo";

export default function Footer() {
  const [email, setEmail] = useState("");
  const [sent, setSent] = useState(false);

  const handleSubmit = (event) => {
    event.preventDefault();
    if (!email.trim()) return;
    setSent(true);
    setEmail("");
  };

  return (
    <footer className="footer">
      <div className="container">
        <div className="footer__grid">
          <div>
            <Link
              to="/"
              className="oah-logo-link"
              style={{ marginBottom: 18 }}
              aria-label="OAH — Accueil"
            >
              <OahLogo />
            </Link>
            <p className="text-muted" style={{ fontSize: "0.9rem", maxWidth: 300 }}>
              {HOTEL.tagline}. Un lieu pensé pour celles et ceux qui cherchent
              l'exception, le calme et l'attention aux détails.
            </p>
            <div className="row" style={{ marginTop: 18 }}>
              <a
                href={`tel:${HOTEL.phone.replace(/\s/g, "")}`}
                className="btn btn--ghost btn--icon"
                aria-label="Téléphone"
              >
                <Icon name="phone" size={16} />
              </a>
              <a
                href={`mailto:${HOTEL.email}`}
                className="btn btn--ghost btn--icon"
                aria-label="Email"
              >
                <Icon name="mail" size={16} />
              </a>
              <a
                href={`https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(
                  "OAH Hôtel Maroc"
                )}`}
                className="btn btn--ghost btn--icon"
                aria-label={HOTEL.locations}
                target="_blank"
                rel="noreferrer"
              >
                <Icon name="pin" size={16} />
              </a>
            </div>
          </div>

          <div>
            <div className="footer__title">Navigation</div>
            <div className="footer__links">
              <Link to="/">Accueil</Link>
              <Link to="/rooms">Chambres &amp; Suites</Link>
              <Link to="/booking">Réserver</Link>
              <Link to="/about">À propos</Link>
              <Link to="/contact">Contact</Link>
            </div>
          </div>

          <div>
            <div className="footer__title">Expériences</div>
            <div className="footer__links">
              <Link to="/rooms">Spa &amp; bien-être</Link>
              <Link to="/rooms">Restauration</Link>
              <Link to="/rooms">Piscine &amp; plage</Link>
              <Link to="/rooms">Salles événements</Link>
            </div>
          </div>

          <div>
            <div className="footer__title">Newsletter</div>
            <p className="text-muted" style={{ fontSize: "0.88rem" }}>
              Offres privées et nouveautés, une fois par mois.
            </p>
            <form onSubmit={handleSubmit} style={{ display: "grid", gap: 10 }}>
              <input
                type="email"
                className="input"
                placeholder="votre@email.com"
                value={email}
                onChange={(event) => {
                  setEmail(event.target.value);
                  setSent(false);
                }}
                aria-label="Email newsletter"
              />
              <button type="submit" className="btn btn--outline btn--sm">
                {sent ? "Merci !" : "S'inscrire"}
              </button>
            </form>
          </div>
        </div>

        <div className="footer__bottom">
          <span>
            {HOTEL.fullName}. Tous droits réservés.
          </span>
          <span className="row" style={{ gap: 8 }}>
            <Icon name="pin" size={14} /> {HOTEL.locations}
          </span>
        </div>
      </div>
    </footer>
  );
}
