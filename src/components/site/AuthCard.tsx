import { useState } from "react";
import { Link, useNavigate } from "@tanstack/react-router";
import { LogIn, Lock, Mail, UserPlus, KeyRound, User } from "lucide-react";
import { inputCls } from "./Field";
import { useAuth } from "@/lib/portal/auth-context";
import { PortalApiError } from "@/lib/api-client";

/** Login / register / reset screens, shown without the site header as on the original. */
export function AuthCard({ mode }: { mode: "login" | "register" | "reset" }) {
  const navigate = useNavigate();
  const auth = useAuth();
  const [name, setName] = useState("");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [confirmation, setConfirmation] = useState("");
  const [error, setError] = useState("");
  const [pending, setPending] = useState(false);
  const Icon = mode === "login" ? LogIn : mode === "register" ? UserPlus : KeyRound;
  const title = mode === "login" ? "Welcome back" : mode === "register" ? "Create your account" : "Reset password";
  const sub = mode === "login" ? "Log in to your account" : mode === "register" ? "Sign up to get started" : "We'll send you a link to reset it";

  async function submit(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault();
    setError("");
    setPending(true);
    try {
      if (mode === "login") {
        const user = await auth.login(email, password);
        if (user.roles.includes("admin")) await navigate({ to: "/admin" });
        else if (user.roles.includes("instructor")) await navigate({ to: "/instructor" });
        else await navigate({ to: "/student" });
      } else if (mode === "register") {
        await auth.register(name, email, password, confirmation);
        await navigate({ to: "/student" });
      } else {
        setError("Password reset requires Laravel integration and is not available in Phase 1.");
      }
    } catch (caught) {
      if (caught instanceof PortalApiError) {
        const fieldError = caught.payload.errors ? Object.values(caught.payload.errors).flat()[0] : null;
        setError(fieldError || caught.payload.message || "Authentication failed.");
      } else {
        setError(caught instanceof Error ? caught.message : "Authentication failed.");
      }
    } finally {
      setPending(false);
    }
  }

  const pw = (label: string, extra?: React.ReactNode) => (
    <div>
      <div className="mb-1.5 flex justify-between text-sm font-medium"><span>{label}</span>{extra}</div>
      <div className="relative"><Lock className="absolute top-3 left-3 size-4 text-muted-foreground" /><input type="password" value={label === "Confirm Password" ? confirmation : password} onChange={(event) => label === "Confirm Password" ? setConfirmation(event.target.value) : setPassword(event.target.value)} required minLength={8} placeholder="••••••••" className={`${inputCls} h-12 pl-10`} /></div>
    </div>
  );
  return (
    <div className="flex min-h-screen flex-col items-center justify-center bg-background px-4 py-16">
      <div className="flex size-14 items-center justify-center rounded-xl bg-primary text-primary-foreground"><Icon className="size-6" /></div>
      <h1 className="mt-5 text-3xl font-bold">{title}</h1>
      <p className="mt-2 text-muted-foreground">{sub}</p>
      <form onSubmit={submit} className="mt-10 w-full max-w-md space-y-4 rounded-2xl border border-border bg-card p-8 shadow-xs">
        {mode === "register" && <div>
          <div className="mb-1.5 text-sm font-medium">Full name</div>
          <div className="relative"><User className="absolute top-3 left-3 size-4 text-muted-foreground" /><input type="text" value={name} onChange={(event) => setName(event.target.value)} required className={`${inputCls} h-12 pl-10`} placeholder="Your name" /></div>
        </div>}
        <div>
          <div className="mb-1.5 text-sm font-medium">{mode === "reset" ? "Email address" : "Email"}</div>
          <div className="relative"><Mail className="absolute top-3 left-3 size-4 text-muted-foreground" /><input type="email" value={email} onChange={(event) => setEmail(event.target.value)} required placeholder="you@example.com" className={`${inputCls} h-12 pl-10`} /></div>
        </div>
        {mode === "login" && pw("Password", <Link to="/forgot-password" className="text-xs">Forgot password?</Link>)}
        {mode === "register" && (<>{pw("Password")}{pw("Confirm Password")}</>)}
        {error && <p role="alert" className="rounded-md border border-destructive/30 bg-destructive/5 px-3 py-2 text-sm text-destructive">{error}</p>}
        <button type="submit" disabled={pending} className="h-12 w-full rounded-md bg-primary text-sm font-medium text-primary-foreground disabled:opacity-60">
          {mode === "login" ? "Log in" : mode === "register" ? "Create account" : "Send reset link"}
        </button>
      </form>
      <p className="mt-6 text-sm text-muted-foreground">
        {mode === "login" && <>Don't have an account? <Link to="/register" className="font-medium text-foreground">Create one</Link></>}
        {mode === "register" && <>Already have an account? <Link to="/login" className="font-medium text-foreground">Log in</Link></>}
        {mode === "reset" && <Link to="/login" className="font-medium text-foreground">Back to log in</Link>}
      </p>
    </div>
  );
}
