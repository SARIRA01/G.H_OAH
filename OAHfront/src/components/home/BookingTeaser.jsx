import Reveal from "../common/Reveal";
import Button from "../common/Button";

export default function BookingTeaser() {
  return (
    <section className="section">
      <div className="container">
        <Reveal className="teaser">
          <div className="teaser__content">
            <span className="eyebrow">Réservation</span>
            <h2>Votre séjour, en trois étapes simples.</h2>
            <p className="lead" style={{ marginBottom: 28 }}>
              Choisissez vos dates, votre chambre et vos attentions. Le reste,
              c'est nous.
            </p>
            <Button to="/booking">Commencer ma réservation</Button>
          </div>
          <div className="teaser__steps">
            {[
              [
                "01",
                "Vos dates",
                "Indiquez votre séjour et le nombre de voyageurs.",
              ],
              [
                "02",
                "Votre chambre",
                "Sélectionnez la chambre qui vous correspond.",
              ],
              [
                "03",
                "Votre confirmation",
                "Paiement sécurisé et confirmation immédiate.",
              ],
            ].map(([num, title, text]) => (
              <div className="teaser__step" key={num}>
                <span>{num}</span>
                <div>
                  <strong>{title}</strong>
                  <p>{text}</p>
                </div>
              </div>
            ))}
          </div>
        </Reveal>
      </div>
    </section>
  );
}
