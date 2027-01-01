import { useState } from "react";
import { HOTEL } from "../../config/hotel";
import contactApi from "../../api/contactApi";
import "./Contact.css";

const EMPTY = { name: "", email: "", subject: "", message: "" };

export default function Contact() {
  const [form, setForm] = useState(EMPTY);
  const [sent, setSent] = useState(false);
  const [sending, setSending] = useState(false);
  const [error, setError] = useState("");

  const update = (key) => (event) =>
    setForm({ ...form, [key]: event.target.value });

  const handleSubmit = async (event) => {
    event.preventDefault();
    setError("");
    setSending(true);

    try {
      await contactApi.send({
        name: form.name.trim(),
        email: form.email.trim(),
        subject: form.subject.trim(),
        message: form.message.trim(),
      });
      setSent(true);
      setForm(EMPTY);
    } catch (err) {
      const data = err?.response?.data;
      const validation = data?.errors
        ? Object.values(data.errors).flat()[0]
        : null;
      setError(
        validation ||
        data?.message ||
        "Impossible d'envoyer le message. Vérifiez votre connexion."
      );
    } finally {
      setSending(false);
    }
  };

  return (
    <section className="contact-page">
      <div className="container contact-page__inner">
        <h1>Contactez-nous</h1>
        <p className="lead">
          Une question, une demande particulière ? Écrivez-nous, nous vous
          répondrons avec plaisir.
        </p>

        <div className="contact-page__info">
          <a
            className="contact-page__info-item"
            href={`tel:${HOTEL.phone.replace(/\s/g, "")}`}
          >
            <span>Téléphone</span>
            <strong>{HOTEL.phone}</strong>
          </a>
          <a
            className="contact-page__info-item"
            href={`mailto:${HOTEL.topBarEmail}`}
          >
            <span>Email</span>
            <strong>{HOTEL.topBarEmail}</strong>
          </a>
          <div className="contact-page__info-item">
            <span>Adresse</span>
            <strong>{HOTEL.locations}</strong>
          </div>
        </div>

        <div className="surface contact-page__form">
          {sent ? (
            <div className="contact-page__success">
              <h2>Message envoyé</h2>
              <p className="text-muted">
                Merci, nous vous répondrons rapidement.
              </p>
              <button
                type="button"
                className="btn btn--outline"
                onClick={() => setSent(false)}
              >
                Envoyer un autre message
              </button>
            </div>
          ) : (
            <form onSubmit={handleSubmit} className="stack">
              <div className="grid grid--2" style={{ gap: 16 }}>
                <div className="field">
                  <label htmlFor="contact-name">Nom</label>
                  <input
                    id="contact-name"
                    className="input"
                    value={form.name}
                    onChange={update("name")}
                    maxLength={100}
                    required
                  />
                </div>
                <div className="field">
                  <label htmlFor="contact-email">Email</label>
                  <input
                    id="contact-email"
                    type="email"
                    className="input"
                    value={form.email}
                    onChange={update("email")}
                    maxLength={255}
                    required
                  />
                </div>
              </div>

              <div className="field">
                <label htmlFor="contact-subject">Sujet</label>
                <input
                  id="contact-subject"
                  className="input"
                  value={form.subject}
                  onChange={update("subject")}
                  maxLength={150}
                  required
                />
              </div>

              <div className="field">
                <label htmlFor="contact-message">Message</label>
                <textarea
                  id="contact-message"
                  className="textarea"
                  value={form.message}
                  onChange={update("message")}
                  maxLength={2000}
                  required
                />
              </div>

              {error && <p className="contact-page__error">{error}</p>}

              <button type="submit" className="btn btn--gold" disabled={sending}>
                {sending ? "Envoi…" : "Envoyer le message"}
              </button>
            </form>
          )}
        </div>
      </div>
    </section>
  );
}
