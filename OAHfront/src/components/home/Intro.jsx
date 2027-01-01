import { Link } from "react-router-dom";
import Reveal from "../common/Reveal";
import Icon from "../common/Icon";

export default function Intro() {
  return (
    <section className="section">
      <div className="container">
        <Reveal className="home-intro">
          <div>
            <span className="eyebrow">Bienvenue à l'OAH</span>
            <h2>
              Un refuge contemporain, <br />
              au bord de l'Atlantique.
            </h2>
          </div>
          <div>
            <p className="text-muted">
              Entre océan et lumière, l'OAH conjugue l'élégance d'une maison de
              famille et le raffinement d'un hôtel de prestige. Huit chambres
              et suites, chacune pensée comme un univers singulier.
            </p>
            <Link to="/about" className="link-arrow">
              Découvrir notre histoire <Icon name="arrowRight" size={16} />
            </Link>
          </div>
        </Reveal>

        <Reveal className="stats">
          {[
            { value: "08", label: "Chambres & suites" },
            { value: "04", label: "Catégories d'exception" },
            { value: "24/7", label: "Conciergerie dédiée" },
            { value: "4.9", label: "Note moyenne clients" },
          ].map((stat) => (
            <div className="stat" key={stat.label}>
              <div className="stat__value">{stat.value}</div>
              <div className="stat__label">{stat.label}</div>
            </div>
          ))}
        </Reveal>
      </div>
    </section>
  );
}
