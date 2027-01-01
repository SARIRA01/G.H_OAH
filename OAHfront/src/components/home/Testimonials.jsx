import Reveal from "../common/Reveal";

export default function Testimonials() {
  return (
    <section className="section section--tight">
      <div className="container">
        <Reveal className="text-center" style={{ marginBottom: 40 }}>
          <span className="eyebrow" style={{ justifyContent: "center" }}>
            Avis clients
          </span>
        </Reveal>

        <Reveal className="reviews-placeholder">
          <p className="reviews-placeholder__text">
            Les avis de nos clients seront publiés ici inchallah.
          </p>
        </Reveal>
      </div>
    </section>
  );
}
