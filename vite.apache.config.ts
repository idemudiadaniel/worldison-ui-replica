import articles from "./src/data/articles.json";
import courses from "./src/data/courses.json";
import industries from "./src/data/industries.json";
import locations from "./src/data/locations.json";
import services from "./src/data/services.json";
import { defineConfig } from "@lovable.dev/vite-tanstack-config";

const detailPaths = (basePath: string, items: { slug: string }[]) =>
  items.map(({ slug }) => `${basePath}/${encodeURIComponent(slug)}`);

const pages = [
  "/",
  "/about",
  "/academy",
  "/contact",
  "/industries",
  "/knowledge-centre",
  "/locations",
  "/privacy-policy",
  "/projects",
  "/refund-policy",
  "/request-service",
  "/services",
  "/terms",
  "/verify-certificate",
  ...detailPaths("/academy", courses),
  ...detailPaths("/industries", industries),
  ...detailPaths("/knowledge-centre", articles),
  ...detailPaths("/locations", locations),
  ...detailPaths("/services", services),
];

export default defineConfig({
  vite: {
    build: {
      assetsDir: "react-assets",
    },
  },
  nitro: false,
  tanstackStart: {
    server: { entry: "server" },
    prerender: {
      enabled: true,
      autoStaticPathsDiscovery: false,
      concurrency: 4,
      crawlLinks: false,
      failOnError: true,
    },
    pages: pages.map((path) => ({ path })),
  },
});
