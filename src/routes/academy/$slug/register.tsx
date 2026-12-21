import { createFileRoute } from "@tanstack/react-router";
import { useEffect } from "react";
import { Container } from "@/components/site/ui";

export const Route = createFileRoute("/academy/$slug/register")({
  component: RegisterCourse,
});

function RegisterCourse() {
  const { slug } = Route.useParams();
  const destination = `/academy/${encodeURIComponent(slug)}`;

  useEffect(() => {
    window.location.replace(destination);
  }, [destination]);

  return (
    <Container className="py-24 text-center text-muted-foreground">
      Opening course details…{" "}
      <a className="underline" href={destination}>
        Continue
      </a>
    </Container>
  );
}
