export default function OahMark({ className = "", size, ...rest }) {
  return (
    <svg
      className={className}
      viewBox="0 0 96 96"
      width={size || undefined}
      height={size || undefined}
      fill="none"
      stroke="currentColor"
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
      focusable="false"
      {...rest}
    >
      <circle cx="48" cy="48" r="44" strokeWidth="1.6" />
      <path
        d="M32 66 L46 30 L46 66 M37.44 52 H64 M64 42 V66"
        strokeWidth="2.6"
      />
    </svg>
  );
}
