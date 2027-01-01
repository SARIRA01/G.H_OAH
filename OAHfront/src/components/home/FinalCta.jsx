import Reveal from "../common/Reveal";
import Button from "../common/Button";
import { HOTEL } from "../../config/hotel";
import { photo } from "../../utils/photo";

export default function FinalCta() {
  return (
    <section className="home-final">
      <div
        className="home-final__bg"
        style={{
          backgroundImage: `url(${photo("1564501049412-61c2a3083791", 2000)})`,
        }}
      />
      <div className="home-final__overlay" />
      <Reveal className="container text-center home-final__content">
        <span className="eyebrow" style={{ justifyContent: "center" }}>
          {HOTEL.locations}
        </span>
        <h2>Il est temps de vous offrir l'exception.</h2>
        <p className="lead" style={{ margin: "0 auto 30px" }}>
          Réservez dès aujourd'hui et laissez-nous composer votre séjour.
          Aucune carte requise pour vérifier les disponibilités.
        </p>
        <div
          className="row"
          style={{ justifyContent: "center", flexWrap: "wrap" }}
        >
          <Button to="/booking">Réserver maintenant</Button>
          <Button to="/contact" variant="outline">
            Nous contacter
          </Button>
        </div>
        <p
          className="text-muted"
          style={{ marginTop: 26, fontSize: "0.82rem" }}
        >
          Arrivée à partir de {HOTEL.checkIn} · Départ jusqu'à {HOTEL.checkOut}
        </p>
      </Reveal>
    </section>
  );
}
