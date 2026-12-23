import { createFileRoute } from "@tanstack/react-router";
import { AuthCard } from "@/components/site/AuthCard";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/register")({
  head: () => pageHead("Create your account — Worldison", "Create a Worldison Academy account."),
  component: () => <AuthCard mode="register" />,
});
