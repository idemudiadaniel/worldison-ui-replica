import { portalApiClient } from "@/lib/api-client";

export type AcademyCategory = { id: number; name: string; courses_count?: number };
export type AcademyLesson = {
  id: number;
  course_id: number;
  outline_id: number | null;
  title: string;
  slug: string | null;
  content: string | null;
  video_url: string | null;
  description: string | null;
  duration: string | null;
  lesson_type: "text" | "video" | "mixed";
  order_no: number;
  status: "draft" | "published";
  attachments: { id: number; file_name: string; file_type: string | null; url: string }[];
};
export type AcademySection = {
  id: number;
  course_id: number;
  title: string;
  description: string | null;
  order_no: number;
  lessons?: AcademyLesson[];
};
export type ManagedCourse = {
  id: number;
  instructor_id: number;
  instructor_name?: string;
  category_id: number | null;
  category?: string | null;
  title: string;
  slug: string | null;
  description: string | null;
  type: "free" | "paid";
  price: string | number;
  price_status: "pending" | "approved";
  thumbnail_url: string | null;
  status: "draft" | "published" | "archived";
  lesson_count?: number;
  outlines?: AcademySection[];
};
export type ManagedList<T> = {
  data: T[];
  links?: { next?: string | null; prev?: string | null };
  meta?: { current_page?: number; per_page?: number; total?: number; last_page?: number };
};

export type CourseInput = {
  title: string;
  category_id?: number | null;
  description?: string;
  type: "free" | "paid";
  price?: number;
  status?: "draft" | "published" | "archived";
  instructor_id?: number;
  thumbnail?: File | null;
};

function formData(values: Record<string, unknown>, method?: string): FormData {
  const body = new FormData();
  if (method) body.append("_method", method);
  for (const [key, value] of Object.entries(values)) {
    if (value === undefined || value === null || value === "") continue;
    if (Array.isArray(value)) value.forEach((item) => item instanceof File && body.append(`${key}[]`, item));
    else if (value instanceof File) body.append(key, value);
    else body.append(key, String(value));
  }
  return body;
}

export const academyCourseService = {
  list(params: { search?: string; category_id?: number; type?: string; per_page?: number } = {}) {
    const query = new URLSearchParams();
    Object.entries(params).forEach(([key, value]) => value !== undefined && value !== "" && query.set(key, String(value)));
    return portalApiClient.get<ManagedCourse[]>(`/courses${query.size ? `?${query}` : ""}`);
  },
  detail(id: number | string) {
    return portalApiClient.get<ManagedCourse>(`/courses/${encodeURIComponent(id)}`);
  },
  create(input: CourseInput) {
    return portalApiClient.post<ManagedCourse>("/courses", formData(input as unknown as Record<string, unknown>));
  },
  update(id: number, input: Partial<CourseInput>) {
    if (input.thumbnail) {
      return portalApiClient.post<ManagedCourse>(`/courses/${id}`, formData(input as Record<string, unknown>, "PATCH"));
    }
    const { thumbnail: _thumbnail, ...payload } = input;
    return portalApiClient.patch<ManagedCourse>(`/courses/${id}`, payload);
  },
  archive(id: number) {
    return portalApiClient.delete<ManagedCourse>(`/courses/${id}`);
  },
};

export const academyCategoryService = {
  list() {
    return portalApiClient.get<AcademyCategory[]>("/categories");
  },
  create(name: string) {
    return portalApiClient.post<AcademyCategory>("/admin/categories", { name });
  },
  update(id: number, name: string) {
    return portalApiClient.patch<AcademyCategory>(`/admin/categories/${id}`, { name });
  },
  remove(id: number) {
    return portalApiClient.delete<{ message: string }>(`/admin/categories/${id}`);
  },
};

export const academyCurriculumService = {
  createSection(courseId: number, input: { title: string; description?: string }) {
    return portalApiClient.post<AcademySection>(`/courses/${courseId}/outlines`, input);
  },
  updateSection(id: number, input: { title?: string; description?: string; order_no?: number }) {
    return portalApiClient.patch<AcademySection>(`/outlines/${id}`, input);
  },
  deleteSection(id: number) {
    return portalApiClient.delete<{ message: string }>(`/outlines/${id}`);
  },
  reorderSections(courseId: number, items: number[]) {
    return portalApiClient.put<{ message: string }>(`/courses/${courseId}/outlines/order`, { items });
  },
  createLesson(courseId: number, input: Record<string, unknown>) {
    return portalApiClient.post<AcademyLesson>(`/courses/${courseId}/lessons`, formData(input));
  },
  updateLesson(id: number, input: Record<string, unknown>) {
    return portalApiClient.post<AcademyLesson>(`/lessons/${id}`, formData(input, "PATCH"));
  },
  deleteLesson(id: number) {
    return portalApiClient.delete<{ message: string }>(`/lessons/${id}`);
  },
  reorderLessons(courseId: number, items: number[]) {
    return portalApiClient.put<{ message: string }>(`/courses/${courseId}/lessons/order`, { items });
  },
  deleteAttachment(lessonId: number, attachmentId: number) {
    return portalApiClient.delete<{ message: string }>(`/lessons/${lessonId}/attachments/${attachmentId}`);
  },
};
