import { afterEach, describe, expect, it, vi } from "vitest";
import { fetchPublishedCourses, type AcademyCourse } from "@/lib/academy-api";

const course = (id: number): AcademyCourse => ({
  id,
  slug: `course-${id}`,
  title: `Course ${id}`,
  description: null,
  type: "free",
  price: 0,
  thumbnail_url: "",
  category_name: null,
  instructor_name: "",
  profile_picture: null,
  lesson_count: 0,
});

const page = (pageNumber: number, pages: number, courses: AcademyCourse[]) =>
  new Response(
    JSON.stringify({
      ok: true,
      data: { courses, total: pages * 100, page: pageNumber, limit: 100, pages },
    }),
    { status: 200 },
  );

afterEach(() => vi.unstubAllGlobals());

describe("Academy API", () => {
  it("loads every published-course page", async () => {
    const fetchMock = vi
      .fn<typeof fetch>()
      .mockResolvedValueOnce(page(1, 2, [course(1)]))
      .mockResolvedValueOnce(page(2, 2, [course(2)]));
    vi.stubGlobal("fetch", fetchMock);

    await expect(fetchPublishedCourses()).resolves.toEqual([course(1), course(2)]);
    expect(fetchMock).toHaveBeenCalledTimes(2);
    expect(fetchMock.mock.calls.map(([url]) => url)).toEqual([
      "/api/courses.php?page=1&limit=100",
      "/api/courses.php?page=2&limit=100",
    ]);
  });
});
