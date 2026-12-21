export type AcademyLesson = {
  id: number;
  title: string;
  order_no: number;
  duration: string | null;
  status: string;
  completed?: number;
};

export type AcademyCourse = {
  id: number;
  slug: string | null;
  title: string;
  description: string | null;
  type: "free" | "paid";
  price: string | number;
  thumbnail_url: string;
  category_name: string | null;
  instructor_name: string;
  profile_picture: string | null;
  bio?: string | null;
  lesson_count: string | number;
  lessons?: AcademyLesson[];
  isEnrolled?: boolean;
  isAuthenticated?: boolean;
  total_lessons?: number;
  completed_lessons?: number;
  progress_percent?: number;
};

type ApiResponse<T> = {
  ok: boolean;
  data?: T;
  error?: string;
};

type CourseList = {
  courses: AcademyCourse[];
  total: number;
  page: number;
  limit: number;
  pages: number;
};

async function requestData<T>(url: string, init?: RequestInit): Promise<T> {
  const response = await fetch(url, {
    credentials: "same-origin",
    ...init,
  });
  const payload = (await response.json()) as ApiResponse<T>;

  if (!response.ok || !payload.ok || payload.data === undefined) {
    throw new Error(payload.error || `Request failed (${response.status})`);
  }

  return payload.data;
}

export async function fetchPublishedCourses(signal?: AbortSignal) {
  const firstPage = await requestData<CourseList>(
    "/api/courses.php?page=1&limit=100",
    signal ? { signal } : undefined,
  );
  if (firstPage.pages <= 1) return firstPage.courses;

  const remainingPages = await Promise.all(
    Array.from({ length: firstPage.pages - 1 }, (_, index) =>
      requestData<CourseList>(
        `/api/courses.php?page=${index + 2}&limit=100`,
        signal ? { signal } : undefined,
      ),
    ),
  );

  return [firstPage, ...remainingPages].flatMap(({ courses }) => courses);
}

export async function fetchAcademyCourse(slugOrId: string, signal?: AbortSignal) {
  const idMatch = /^id-(\d+)$/.exec(slugOrId);
  const query = idMatch
    ? `id=${encodeURIComponent(idMatch[1]!)}`
    : `slug=${encodeURIComponent(slugOrId)}`;
  return requestData<AcademyCourse>(`/api/course.php?${query}`, signal ? { signal } : undefined);
}

export async function enrollInFreeCourse(courseId: number) {
  const { token } = await requestData<{ token: string }>("/api/csrf.php");
  return requestData<{ success: boolean; message?: string }>("/api/enroll.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-Token": token,
    },
    body: JSON.stringify({ course_id: courseId }),
  });
}

export function coursePath(course: Pick<AcademyCourse, "id" | "slug">) {
  return `/academy/${encodeURIComponent(course.slug || `id-${course.id}`)}`;
}

export function learningPath(lessonId: number) {
  return `/admin/watch_lesson.php?id=${encodeURIComponent(lessonId)}`;
}

export function courseFee(course: Pick<AcademyCourse, "price" | "type">) {
  if (course.type !== "paid") return "Free";
  const price = Number(course.price);
  return `₦${Number.isFinite(price) ? price.toLocaleString("en-NG", { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : "0.00"}`;
}

export function courseSummary(description: string | null) {
  return (description || "")
    .replace(/<[^>]*>/g, " ")
    .replace(/\s+/g, " ")
    .trim();
}
