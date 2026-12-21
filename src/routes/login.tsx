import { createFileRoute } from "@tanstack/react-router";
import { PhpRedirect } from "@/components/site/PhpRedirect";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/login")({
  head: () => pageHead("Log in — Worldison", "Log in to your Worldison Academy account."),
  component: () => <PhpRedirect href="/login.php" label="Worldison Academy login" />,
});
