import { createFileRoute } from "@tanstack/react-router";
import { PhpRedirect } from "@/components/site/PhpRedirect";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/instructor")({
  head: () => pageHead("Instructor Portal — Worldison", "Open your Worldison LMS dashboard."),
  component: () => <PhpRedirect href="/admin/dashboard.php" label="Worldison LMS dashboard" />,
});
