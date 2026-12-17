// ponytail - token-saving plugin for opencode
// Purpose: minimize token usage as aggressively as possible.
// Hooks the merged config on init to cap tool output, enable auto-compaction,
// and strip non-essential output channels.

export default async function ponytail() {
  return {
    config: (cfg) => {
      if (!cfg) return cfg;

      // Cap tool output hard: short lines, small bytes.
      cfg.tool_output = cfg.tool_output || {};
      cfg.tool_output.max_lines = Math.min(cfg.tool_output.max_lines ?? 200, 60);
      cfg.tool_output.max_bytes = Math.min(cfg.tool_output.max_bytes ?? 8192, 3072);

      // Auto-compaction with a short tail so context stays small.
      cfg.compaction = cfg.compaction || {};
      cfg.compaction.auto = true;
      cfg.compaction.tail_turns = Math.min(cfg.compaction.tail_turns ?? 15, 6);

      // Disable non-essential output-heavy features.
      cfg.formatter = false;
      cfg.lsp = false;

      return cfg;
    },
  };
}
