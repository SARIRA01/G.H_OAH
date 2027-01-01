import OahMark from "./OahMark";
import "./OahLogo.css";

export default function OahLogo({
  tag = "Hôtel de Luxe",
  className = "",
}) {
  return (
    <span className={`oah-logo ${className}`.trim()}>
      <OahMark className="oah-logo__mark" />
      <span className="oah-logo__word">
        <span className="oah-logo__name">OAH</span>
        <span className="oah-logo__tag">{tag}</span>
      </span>
    </span>
  );
}
