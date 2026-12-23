import { createFileRoute } from "@tanstack/react-router";
import { AuthCard } from "@/components/site/AuthCard";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/login")({
  head: () => pageHead("Log in — Worldison", "Log in to your Worldison Academy account."),
  component: () => <AuthCard mode="login" />,
});
