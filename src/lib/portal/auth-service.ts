import { portalApiClient } from "@/lib/api-client";

export type AuthUser = {
  id: number;
  name: string;
  email: string;
  is_active: boolean;
  roles: string[];
};

export type LoginInput = { email: string; password: string; remember?: boolean };
export type RegisterInput = { name: string; email: string; password: string; password_confirmation: string };

export const portalAuthService = {
  register(input: RegisterInput) {
    return portalApiClient.post<AuthUser>("/auth/register", input);
  },
  login(input: LoginInput) {
    return portalApiClient.post<AuthUser>("/auth/login", input);
  },
  logout() {
    return portalApiClient.post<{ message: string }>("/auth/logout");
  },
  me() {
    return portalApiClient.get<AuthUser>("/me");
  },
};

export type AdminUser = AuthUser & { created_at?: string; updated_at?: string };

export const portalAdminUsersService = {
  list(params: { search?: string; role?: string; page?: number; per_page?: number } = {}) {
    const query = new URLSearchParams();
    if (params.search) query.set("search", params.search);
    if (params.role) query.set("role", params.role);
    if (params.page) query.set("page", String(params.page));
    if (params.per_page) query.set("per_page", String(params.per_page));
    const suffix = query.size ? `?${query.toString()}` : "";
    return portalApiClient.get<{ id: number; name: string; email: string; is_active: boolean; roles: string[] }[]>(`/admin/users${suffix}`);
  },
  create(input: { name: string; email: string; password: string; roles: string[]; is_active?: boolean }) {
    return portalApiClient.post<AdminUser>("/admin/users", input);
  },
  update(id: number, input: { name?: string; email?: string; password?: string; roles?: string[]; is_active?: boolean }) {
    return portalApiClient.patch<AdminUser>(`/admin/users/${id}`, input);
  },
  deactivate(id: number) {
    return portalApiClient.delete<AdminUser>(`/admin/users/${id}`);
  },
};
