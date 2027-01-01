import { useEffect, useState } from "react";
import { Link, NavLink, useLocation } from "react-router-dom";
import { HOTEL } from "../../config/hotel";
import Button from "./Button";
import Icon from "./Icon";
import OahLogo from "./OahLogo";

const LINKS = [
  { to: "/", label: "Accueil", end: true },
  { to: "/rooms", label: "Chambres" },
  { to: "/about", label: "À propos" },
  { to: "/contact", label: "Contact" },
];

const TOPBAR_EMAIL = HOTEL.topBarEmail;
const phoneHref = `tel:${HOTEL.phone.replace(/\s/g, "")}`;

export default function Navbar() {
  const [open, setOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const location = useLocation();

  useEffect(() => {
    let frame = 0;

    const update = () => {
      frame = 0;
      setScrolled(window.scrollY > 16);
    };

    const onScroll = () => {
      if (frame) return;
      frame = window.requestAnimationFrame(update);
    };

    update();
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll, { passive: true });

    return () => {
      window.removeEventListener("scroll", onScroll);
      window.removeEventListener("resize", onScroll);
      if (frame) window.cancelAnimationFrame(frame);
    };
  }, []);

  useEffect(() => {
    setOpen(false);
  }, [location.pathname]);

  useEffect(() => {
    document.body.style.overflow = open ? "hidden" : "";
    return () => {
      document.body.style.overflow = "";
    };
  }, [open]);

  return (
    <>
      <header className="navbar navbar--solid">
        {/* Top utility bar */}
        <div className={`topbar-nav${scrolled ? " is-hidden" : ""}`}>
          <div className="container topbar-nav__inner">
              <div className="topbar-nav__group">
                <a href={phoneHref} aria-label={`Appeler ${HOTEL.phone}`}>
                  <Icon name="phone" size={13} />
                  <span>{HOTEL.phone}</span>
                </a>
                <a
                  href={`mailto:${TOPBAR_EMAIL}`}
                  aria-label={`Écrire à ${TOPBAR_EMAIL}`}
                >
                  <Icon name="mail" size={13} />
                  <span>{TOPBAR_EMAIL}</span>
                </a>
              </div>
              <div className="topbar-nav__group">
                <span className="topbar-nav__muted">
                  <Icon name="pin" size={13} />
                  <span>{HOTEL.locations}</span>
                </span>
                <span className="topbar-nav__badge">
                  <Icon name="clock" size={13} />
                  <span>{HOTEL.concierge}</span>
                </span>
              </div>
            </div>
        </div>

        {/* Main navigation */}
        <div className="container navbar__inner">
          <Link to="/" className="oah-logo-link" aria-label="OAH — Accueil">
            <OahLogo />
          </Link>

          <nav className="navbar__links" aria-label="Navigation principale">
            {LINKS.map((link) => (
              <NavLink
                key={link.to}
                to={link.to}
                end={link.end}
                className={({ isActive }) =>
                  `navbar__link${isActive ? " active" : ""}`
                }
              >
                {link.label}
              </NavLink>
            ))}
          </nav>

          <div className="navbar__actions">
            <Link to="/login" className="navbar__link navbar__login">
              Connexion
            </Link>
            <Button to="/booking" size="sm">
              Réserver
            </Button>
          </div>

          <button
            type="button"
            className="burger"
            onClick={() => setOpen(true)}
            aria-label="Ouvrir le menu"
            aria-expanded={open}
          >
            <Icon name="menu" size={22} />
          </button>
        </div>
      </header>

      {/* Mobile menu */}
      {open && (
        <div className="mobile-menu">
          <div className="mobile-menu__top">
            <Link to="/" className="oah-logo-link">
              <OahLogo />
            </Link>
            <button
              type="button"
              className="modal__close"
              onClick={() => setOpen(false)}
              aria-label="Fermer le menu"
            >
              ✕
            </button>
          </div>

          <nav className="mobile-menu__links" aria-label="Navigation mobile">
            {LINKS.map((link, index) => (
              <NavLink
                key={link.to}
                to={link.to}
                end={link.end}
                className="mobile-menu__link"
                style={{ animationDelay: `${0.05 * (index + 1)}s` }}
              >
                {link.label}
              </NavLink>
            ))}
          </nav>

          <div className="mobile-menu__contact">
            <a href={phoneHref}>
              <Icon name="phone" size={15} /> {HOTEL.phone}
            </a>
            <a href={`mailto:${TOPBAR_EMAIL}`}>
              <Icon name="mail" size={15} /> {TOPBAR_EMAIL}
            </a>
            <span>
              <Icon name="pin" size={15} /> {HOTEL.locations}
            </span>
            <span>
              <Icon name="clock" size={15} /> {HOTEL.concierge}
            </span>
          </div>

          <div className="mobile-menu__actions">
            <Button to="/booking" block>
              Réserver une chambre
            </Button>
            <Button to="/login" variant="outline" block>
              Connexion
            </Button>
          </div>
        </div>
      )}
    </>
  );
}
