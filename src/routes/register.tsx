import { createFileRoute } from "@tanstack/react-router";
import { PhpRedirect } from "@/components/site/PhpRedirect";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/register")({
  head: () => pageHead("Create your account — Worldison", "Create a Worldison Academy account."),
  component: () => <PhpRedirect href="/register.php" label="Worldison Academy registration" />,
});
