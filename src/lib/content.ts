// Typed access to the page content extracted word-for-word from the original site.
import servicesJson from "@/data/services.json";
import industriesJson from "@/data/industries.json";
import locationsJson from "@/data/locations.json";
import coursesJson from "@/data/courses.json";
import articlesJson from "@/data/articles.json";
import legalJson from "@/data/legal.json";

export type Service = {
  slug: string; tag: string; title: string; subtitle: string; image: string; overview: string;
  includedIntro?: string; included?: { image: string; title: string; description: string }[];
  includedList?: string[]; quoteHref: string;
};
export type Industry = {
  slug: string; title: string; subtitle: string; aboutHeading: string; about: string[];
  servicesHeading: string; services: string[]; ctaHeading: string; ctaText: string; quoteHref: string;
};
export type Location = Industry & { region: string; industriesHeading: string; industries: string[] };
export type Course = {
  slug: string; category: string; level: string; title: string; subtitle: string; duration: string;
  instructor: string; seats: number; image: string; overview: string[]; outline: string[];
  curriculumIntro: string; curriculum: string[]; unlockText: string; requirements: string[];
  assessment: { title: string; text: string }[]; fee: string; starts: string; payNote: string;
};
export type Article = { slug: string; category: string; title: string; meta: string; image: string; body: string };
export type Legal = { title: string; updated: string; body: string };

export const services = servicesJson as Service[];
export const industries = industriesJson as Industry[];
export const locations = locationsJson as Location[];
export const courses = coursesJson as Course[];
export const articles = articlesJson as Article[];
export const legal = legalJson as Record<"privacy-policy" | "refund-policy" | "terms", Legal>;

// Card order as listed on the original Services, Industries, Locations and Academy pages.
export const SERVICE_ORDER = ["hse-safety", " Fire Systems", "environmental", "cleaning", "fumigation", "security", "training", "equipment-ppe", "consultancy"];
export const INDUSTRY_ORDER = ["oil-and-gas", "manufacturing", "construction", "logistics", "aviation", "healthcare", "hospitality", "hotels", "retail", "warehousing", "education", "government", "ngos", "residential-and-estates", "agriculture"];
export const LOCATION_ORDER = ["benin-city", "edo-state", "asaba", "delta-state", "warri", "akoko-edo", "auchi", "ekpoma", "south-south-nigeria"];
export const COURSE_ORDER = ["hse-level-3", "env-management", "fire-safety", "first-aid", "hse-level-2", "hse-level-1", "Industrial-Cleaning-Service"];

export function ordered<T extends { slug: string }>(list: T[], order: string[]) {
  return order.map((s) => list.find((x) => x.slug === s)).filter((x): x is T => Boolean(x));
}
export function splitArticleMeta(meta: string) {
  const m = meta.match(/^(.*?)(\d{1,2} \w+ \d{4})$/);
  return { author: m?.[1] ?? "", date: m?.[2] ?? meta };
}
