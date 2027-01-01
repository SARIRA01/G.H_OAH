import Reveal from "../common/Reveal";
import Button from "../common/Button";
import Icon from "../common/Icon";
import { photo } from "../../utils/photo";

export default function Experience() {
  return (
    <section className="section">
      <div className="container split">
        <Reveal variant="left" className="split__media">
          <img
            src={photo("1571896349842-33c89424de2d")}
            alt="Piscine à débordement de l'hôtel"
          />
          <div className="split__frame" />
        </Reveal>

        <Reveal variant="right">
          <span className="eyebrow">L'expérience OAH</span>
          <h2>Un séjour qui vous ressemble</h2>
          <p className="text-muted">
            Nous croyons que le vrai luxe, c'est l'attention. Chaque séjour est
            orchestré selon vos envies, sans jamais être intrusif.
          </p>
          <ul className="feature-list">
            {[
              "Arrivée personnalisée et check-in en chambre",
              "Petit-déjeuner servi quand vous le souhaitez",
              "Conciergerie disponible à toute heure",
              "Expériences privées : spa, dîner, excursions",
            ].map((item) => (
              <li key={item}>
                <span className="feature-list__icon">
                  <Icon name="check" size={14} />
                </span>
                {item}
              </li>
            ))}
          </ul>
          <Button to="/booking" variant="gold">
            Vivre l'expérience
          </Button>
        </Reveal>
      </div>
    </section>
  );
}
