import { createFileRoute } from "@tanstack/react-router";
import { Send, Sparkles } from "lucide-react";
import { inputCls } from "@/components/site/Field";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/assistant")({
  head: () => pageHead("Worldison Service Assistant", "Submit service requests & check status — powered by AI"),
  component: () => (
    <div className="grid min-h-[600px] border-b border-border md:grid-cols-[280px_1fr]">
      <aside className="hidden border-r border-border bg-card p-4 md:block">
        <button className="w-full rounded-md border border-border py-2 text-sm font-medium">New Chat</button>
        <p className="mt-4 text-center text-xs text-muted-foreground">No conversations yet</p>
      </aside>
      <div className="flex flex-col">
        <div className="border-b border-border p-4"><h1 className="font-bold">Worldison Service Assistant</h1><p className="text-xs text-muted-foreground">Submit service requests & check status — powered by AI</p></div>
        <div className="flex flex-1 flex-col items-center justify-center p-8 text-center">
          <span className="flex size-14 items-center justify-center rounded-full bg-accent-soft text-accent"><Sparkles className="size-6" /></span>
          <h2 className="mt-4 text-lg font-bold">How can I help you?</h2>
          <p className="mt-2 max-w-md text-sm text-muted-foreground">I can help you submit a new service request or check the status of an existing one. Just start chatting!</p>
          <div className="mt-5 flex flex-wrap justify-center gap-2">
            {["I want to request a service", "Check my request status", "What services do you offer?"].map((q) => <button key={q} className="rounded-full border border-border bg-card px-4 py-2 text-sm">{q}</button>)}
          </div>
        </div>
        <form className="flex gap-2 border-t border-border p-4" onSubmit={(e) => e.preventDefault()}>
          <input placeholder="Type your message..." className={inputCls} />
          <button className="flex size-10 shrink-0 items-center justify-center rounded-md bg-accent text-accent-foreground" aria-label="Send"><Send className="size-4" /></button>
        </form>
      </div>
    </div>
  ),
});
