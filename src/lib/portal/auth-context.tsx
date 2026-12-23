import { createContext, useContext, useEffect, useState, type ReactNode } from "react";
import { portalAuthService, type AuthUser } from "./auth-service";

export type AuthContextValue = {
  user: AuthUser | null;
  loading: boolean;
  login: (email: string, password: string) => Promise<AuthUser>;
  register: (name: string, email: string, password: string, passwordConfirmation: string) => Promise<AuthUser>;
  logout: () => Promise<void>;
  refresh: () => Promise<AuthUser | null>;
};

const AuthContext = createContext<AuthContextValue | null>(null);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<AuthUser | null>(null);
  const [loading, setLoading] = useState(true);

  async function refresh() {
    try {
      const response = await portalAuthService.me();
      setUser(response.data);
      return response.data;
    } catch (error) {
      if (typeof error === "object" && error !== null && "status" in error && error.status === 401) {
        setUser(null);
        return null;
      }
      setUser(null);
      return null;
    } finally {
      setLoading(false);
    }
  }

  useEffect(() => {
    void refresh();
    const onExpired = () => {
      setUser(null);
      if (typeof window !== "undefined" && window.location.pathname !== "/login") {
        window.location.assign("/login");
      }
    };
    window.addEventListener("worldison:session-expired", onExpired);
    return () => window.removeEventListener("worldison:session-expired", onExpired);
  }, []);

  async function login(email: string, password: string) {
    const response = await portalAuthService.login({ email, password });
    setUser(response.data);
    return response.data;
  }

  async function register(name: string, email: string, password: string, passwordConfirmation: string) {
    const response = await portalAuthService.register({
      name,
      email,
      password,
      password_confirmation: passwordConfirmation,
    });
    setUser(response.data);
    return response.data;
  }

  async function logout() {
    try {
      await portalAuthService.logout();
    } finally {
      setUser(null);
    }
  }

  return (
    <AuthContext.Provider value={{ user, loading, login, register, logout, refresh }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const context = useContext(AuthContext);
  if (!context) throw new Error("useAuth must be used inside AuthProvider");
  return context;
}

export function hasRole(user: AuthUser | null, role: "student" | "instructor" | "admin") {
  return Boolean(user?.roles.includes(role));
}
