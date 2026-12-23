export type ApiEnvelope<T> = {
  data: T;
  meta?: {
    page?: number;
    per_page?: number;
    total?: number;
  };
  links?: {
    first?: string;
    last?: string;
    prev?: string | null;
    next?: string | null;
  };
};

export type ApiError = {
  code: string;
  message: string;
  errors?: Record<string, string[]>;
  request_id?: string;
};

export class PortalApiError extends Error {
  constructor(public status: number, public payload: ApiError) {
    super(payload.message);
    this.name = "PortalApiError";
  }
}

export function createApiClient(baseUrl = import.meta.env.VITE_API_BASE_URL || "/api/v1") {
  async function ensureCsrfCookie(): Promise<void> {
    if (typeof document === "undefined") return;

    const backendOrigin = baseUrl.startsWith("http")
      ? new URL(baseUrl).origin
      : window.location.origin;
    await fetch(`${backendOrigin}/sanctum/csrf-cookie`, {
      credentials: "include",
      headers: { Accept: "application/json" },
    });
  }

  function xsrfHeader(): Record<string, string> {
    if (typeof document === "undefined") return {};
    const token = document.cookie
      .split("; ")
      .find((cookie) => cookie.startsWith("XSRF-TOKEN="))
      ?.split("=")[1];
    return token ? { "X-XSRF-TOKEN": decodeURIComponent(token) } : {};
  }

  async function request<T>(path: string, init?: RequestInit): Promise<ApiEnvelope<T>> {
    const method = (init?.method || "GET").toUpperCase();
    if (["POST", "PUT", "PATCH", "DELETE"].includes(method)) {
      await ensureCsrfCookie();
    }

    const url = baseUrl.startsWith("http")
      ? `${baseUrl.replace(/\/$/, "")}${path}`
      : `${baseUrl.replace(/\/$/, "")}${path}`;
    const response = await fetch(url, {
      credentials: "include",
      ...init,
      headers: { Accept: "application/json", ...xsrfHeader(), ...init?.headers },
    });

    const payload = (await response.json().catch(() => ({}))) as ApiEnvelope<T> | ApiError & { message?: string; errors?: Record<string, string[]> };
    if (!response.ok) {
      if (response.status === 401 && typeof window !== "undefined") {
        window.dispatchEvent(new CustomEvent("worldison:session-expired"));
      }
      const error = "code" in payload
        ? payload
        : {
            code: "HTTP_ERROR",
            message: "message" in payload && payload.message ? payload.message : `Request failed (${response.status})`,
            errors: "errors" in payload ? payload.errors : undefined,
          };
      throw new PortalApiError(response.status, error);
    }
    return payload as ApiEnvelope<T>;
  }

  return {
    get: <T>(path: string, signal?: AbortSignal) => request<T>(path, { method: "GET", signal }),
    post: <T>(path: string, body?: unknown) => request<T>(path, {
      method: "POST",
      headers: body instanceof FormData ? undefined : { "Content-Type": "application/json" },
      body: body instanceof FormData ? body : body === undefined ? undefined : JSON.stringify(body),
    }),
    patch: <T>(path: string, body: unknown) => request<T>(path, {
      method: "PATCH",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(body),
    }),
    put: <T>(path: string, body: unknown) => request<T>(path, {
      method: "PUT",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(body),
    }),
    delete: <T>(path: string) => request<T>(path, { method: "DELETE" }),
  };
}

export const portalApiClient = createApiClient();
