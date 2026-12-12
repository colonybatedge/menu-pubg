using System;
using System.Collections.Generic;
using System.Linq;

namespace menupubg;

public static class BuildInfo
{
    public const string Version = "33mw-f45395";
    private static readonly string[] TOPICS = { "core", "utils", "misc" };

public static IReadOnlyList<string> Head()
        => TOPICS.Take(2).ToArray();
}
// n2ym-7d39
