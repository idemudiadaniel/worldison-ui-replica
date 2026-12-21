import { createFileRoute } from "@tanstack/react-router";
import { PhpRedirect } from "@/components/site/PhpRedirect";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/staff")({
  head: () => pageHead("LMS Dashboard — Worldison", "Open your Worldison LMS dashboard."),
  component: () => <PhpRedirect href="/admin/dashboard.php" label="Worldison LMS dashboard" />,
});
