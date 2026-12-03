import { Link } from "@tanstack/react-router";
import { LogIn, Lock, Mail, UserPlus, KeyRound } from "lucide-react";
import { inputCls } from "./Field";

/** Login / register / reset screens, shown without the site header as on the original. */
export function AuthCard({ mode }: { mode: "login" | "register" | "reset" }) {
  const Icon = mode === "login" ? LogIn : mode === "register" ? UserPlus : KeyRound;
  const title = mode === "login" ? "Welcome back" : mode === "register" ? "Create your account" : "Reset password";
  const sub = mode === "login" ? "Log in to your account" : mode === "register" ? "Sign up to get started" : "We'll send you a link to reset it";
  const pw = (label: string, extra?: React.ReactNode) => (
    <div>
      <div className="mb-1.5 flex justify-between text-sm font-medium"><span>{label}</span>{extra}</div>
      <div className="relative"><Lock className="absolute top-3 left-3 size-4 text-muted-foreground" /><input type="password" placeholder="••••••••" className={`${inputCls} h-12 pl-10`} /></div>
    </div>
  );
  return (
    <div className="flex min-h-screen flex-col items-center justify-center bg-background px-4 py-16">
      <div className="flex size-14 items-center justify-center rounded-xl bg-primary text-primary-foreground"><Icon className="size-6" /></div>
      <h1 className="mt-5 text-3xl font-bold">{title}</h1>
      <p className="mt-2 text-muted-foreground">{sub}</p>
      <form onSubmit={(e) => e.preventDefault()} className="mt-10 w-full max-w-md space-y-4 rounded-2xl border border-border bg-card p-8 shadow-xs">
        {mode !== "reset" && (<>
          <button type="button" className="flex h-12 w-full items-center justify-center gap-3 rounded-md border border-border text-sm font-medium">Continue with Google</button>
          <div className="flex items-center gap-3 text-xs text-muted-foreground"><span className="h-px flex-1 bg-border" />OR<span className="h-px flex-1 bg-border" /></div>
        </>)}
        <div>
          <div className="mb-1.5 text-sm font-medium">{mode === "reset" ? "Email address" : "Email"}</div>
          <div className="relative"><Mail className="absolute top-3 left-3 size-4 text-muted-foreground" /><input type="email" placeholder="you@example.com" className={`${inputCls} h-12 pl-10`} /></div>
        </div>
        {mode === "login" && pw("Password", <Link to="/forgot-password" className="text-xs">Forgot password?</Link>)}
        {mode === "register" && (<>{pw("Password")}{pw("Confirm Password")}</>)}
        <button type="submit" className="h-12 w-full rounded-md bg-primary text-sm font-medium text-primary-foreground">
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
