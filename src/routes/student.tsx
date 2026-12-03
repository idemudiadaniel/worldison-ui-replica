import { createFileRoute } from "@tanstack/react-router";
import { AuthCard } from "@/components/site/AuthCard";
import { pageHead } from "@/lib/site";

// The original /student shows this sign-in screen to signed-out visitors; the portal behind it could not be viewed.
export const Route = createFileRoute("/student")({
  head: () => pageHead("Log in — Worldison", "Log in to your account"),
  component: () => <AuthCard mode="login" />,
});
