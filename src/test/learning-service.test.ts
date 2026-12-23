import { describe, expect, it, vi, beforeEach } from "vitest";
import { learningService } from "@/lib/portal/learning-service";

describe("learningService", () => {
  beforeEach(() => {
    vi.restoreAllMocks();
  });

  it("uses the enrollment and resume learning endpoints", async () => {
    const fetchMock = vi.spyOn(globalThis, "fetch").mockImplementation(async (input) => {
      const url = String(input);
      if (url.includes("/enrollments")) {
        return new Response(JSON.stringify({ data: { id: 1, course_id: 12, status: "active", enrolled_at: "2026-12-23" } }), { status: 201, headers: { "Content-Type": "application/json" } });
      }
      return new Response(JSON.stringify({ data: [] }), { status: 200, headers: { "Content-Type": "application/json" } });
    });

    await learningService.enroll(12);
    await learningService.myLearning();

    expect(fetchMock).toHaveBeenCalledWith(
      "http://localhost:8000/api/v1/enrollments",
      expect.objectContaining({ method: "POST", credentials: "include" }),
    );
  });

  it("uses protected course, lesson and completion endpoints", async () => {
    const fetchMock = vi.spyOn(globalThis, "fetch").mockResolvedValue(
      new Response(JSON.stringify({ data: {} }), { status: 200, headers: { "Content-Type": "application/json" } }),
    );

    await learningService.course(12);
    await learningService.lesson(45);
    await learningService.completeLesson(45);

    expect(fetchMock.mock.calls.some(([input]) => String(input) === "http://localhost:8000/api/v1/learning/courses/12")).toBe(true);
    expect(fetchMock.mock.calls.some(([input]) => String(input) === "http://localhost:8000/api/v1/learning/lessons/45")).toBe(true);
    expect(fetchMock.mock.calls.some(([input, init]) => String(input) === "http://localhost:8000/api/v1/learning/lessons/45/complete" && init?.method === "POST")).toBe(true);
  });
});
