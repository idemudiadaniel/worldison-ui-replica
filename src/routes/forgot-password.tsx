import { createFileRoute } from "@tanstack/react-router";
import { AuthCard } from "@/components/site/AuthCard";
import { pageHead } from "@/lib/site";
export const Route = createFileRoute("/forgot-password")({ head: () => pageHead("Reset password — Worldison", "We'll send you a link to reset it"), component: () => <AuthCard mode="reset" /> });
