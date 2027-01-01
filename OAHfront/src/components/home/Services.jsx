import Reveal from "../common/Reveal";
import Icon from "../common/Icon";

const AMENITIES = [
  {
    icon: "pool",
    title: "Piscine & plage privée",
    text: "Un bassin à débordement face à l'océan, ouvert de l'aube au crépuscule.",
  },
  {
    icon: "spa",
    title: "Spa & bien-être",
    text: "Soins sur mesure, hammam et rituels de relaxation profonde.",
  },
  {
    icon: "dining",
    title: "Table gastronomique",
    text: "Une cuisine méditerranéenne signée par notre chef, produits du marché.",
  },
  {
    icon: "concierge",
    title: "Conciergerie 24/7",
    text: "Transferts, réservations, expériences privées : nous nous occupons de tout.",
  },
  {
    icon: "wifi",
    title: "Wi-Fi fibre",
    text: "Une connexion haut débit et sécurisée dans tous les espaces.",
  },
  {
    icon: "parking",
    title: "Voiturier",
    text: "Parking privé, voiturier et bornes de recharge pour véhicules électriques.",
  },
  {
    icon: "gym",
    title: "Fitness & yoga",
    text: "Salle équipée et cours de yoga au lever du soleil sur la terrasse.",
  },
  {
    icon: "shield",
    title: "Sécurité & discrétion",
    text: "Accès contrôlé et service attentionné, pour une tranquillité totale.",
  },
];

export default function Services() {
  return (
    <section className="section section--burgundy">
      <div className="container">
        <Reveal className="text-center" style={{ marginBottom: 48 }}>
          <span className="eyebrow" style={{ justifyContent: "center" }}>
            Services & équipements
          </span>
          <h2 style={{ margin: 0 }}>Tout est pensé pour vous</h2>
        </Reveal>

        <div className="grid grid--4 amenities-grid">
          {AMENITIES.map((amenity, index) => (
            <Reveal key={amenity.title} delay={(index % 4) * 70}>
              <div className="amenity">
                <span className="amenity__icon">
                  <Icon name={amenity.icon} size={22} />
                </span>
                <h3>{amenity.title}</h3>
                <p>{amenity.text}</p>
              </div>
            </Reveal>
          ))}
        </div>
      </div>
    </section>
  );
}
