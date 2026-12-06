#!/usr/bin/env bash
# Called from the main-branch release workflow before accessing the deployment environment.
set -euo pipefail

tag="${1:-}"
commit="${2:?Expected the dispatched main commit SHA}"
if [[ ! "$tag" =~ ^v[0-9]+\.[0-9]+\.[0-9]+$ ]]; then
  echo 'Enter a release tag in vX.Y.Z format.' >&2
  exit 1
fi

if ! tagged_commit=$(git rev-parse --verify "refs/tags/$tag^{commit}") || [[ "$tagged_commit" != "$commit" ]]; then
  echo 'The release tag must point to the exact main commit selected for this run.' >&2
  exit 1
fi

version="${tag#v}"
header="$(sed -n 's/^ \* Version:[[:space:]]*//p' spelhubben-weather.php | tr -d '\r')"
stable="$(sed -n 's/^Stable tag:[[:space:]]*//p' readme.txt | tr -d '\r')"
constant="$(sed -n "s/.*define( 'SV_VADER_VER', '\([^']*\)' ).*/\1/p" spelhubben-weather.php)"
if [[ "$version" != "$header" || "$version" != "$stable" || "$version" != "$constant" ]]; then
  echo 'The tag, plugin header, Stable tag and version constant must agree.' >&2
  exit 1
fi

echo "Validated $tag at $commit."
if [[ -n "${GITHUB_OUTPUT:-}" ]]; then
  echo "version=$version" >> "$GITHUB_OUTPUT"
fi
