// Shared constants copied verbatim from the original Worldison site.
export const LOGO_URL =
  "https://media.base44.com/images/public/6a90176403bc551cc777dc36/e7f560acb_logo.jpg/v1/fit/w_180,h_180/e7f560acb_logo.jpg";
export const PHONE = "+234 813 082 6625";
export const PHONE_HREF = "tel:+2348130826625";
export const EMAIL = "info@worldison.org";

export const NAV = [
  { to: "/", label: "Home" },
  { to: "/services", label: "Services" },
  { to: "/locations", label: "Locations" },
  { to: "/industries", label: "Industries" },
  { to: "/knowledge-centre", label: "Knowledge" },
  { to: "/academy", label: "Academy" },
  { to: "/about", label: "About" },
  { to: "/contact", label: "Contact" },
] as const;

export const SOCIALS = [
  { name: "LinkedIn", handle: "@worldison_sfc", href: "https://www.linkedin.com/company/worldison-sfc" },
  { name: "Facebook", handle: "wsfcompany", href: "https://www.facebook.com/wsfcompany" },
  { name: "X (Twitter)", handle: "@worldison", href: "https://twitter.com/worldison" },
  { name: "Instagram", handle: "Worldison_sfc", href: "https://www.instagram.com/Worldison_sfc" },
  { name: "YouTube", handle: "worldison safety company", href: "https://www.youtube.com/@worldisonsafetycompany" },
  { name: "TikTok", handle: "Worldison01", href: "https://www.tiktok.com/@Worldison01" },
  { name: "WhatsApp", handle: "", href: "https://wa.me/2348130826625" },
  {
    name: "Google Business",
    handle: "Worldison — Benin City",
    href: "https://www.google.com/maps?um=1&ie=UTF-8&fb=1&gl=ng&sa=X&geocode=KVkTe4pcLUcQMTFHeWe6Zrpb&daddr=197+Ugbowo-Lagos+Rd,+opposite+Ohonba+Line,+Use,+Benin+City+234332,+Edo",
  },
] as const;

export const SERVICE_OPTIONS = [
  "HSE & Safety Services",
  "Environmental Services",
  "Cleaning Services",
  "Fumigation & Pest Control",
  "Security Services",
  "Training & Consultancy",
  "Equipment & PPE Supply",
  "Other",
];

export function pageHead(title: string, description: string) {
  return {
    meta: [
      { title },
      { name: "description", content: description },
      { property: "og:title", content: title },
      { property: "og:description", content: description },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  };
}
