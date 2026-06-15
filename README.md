# Deploy

Deploy is the self-hosted deployment panel for the Artnesh infrastructure.

This repository is based on Coolify v4 and is customized for:

- Deploy panel branding
- `deploy.artnesh.cloud`
- local development on this Mac
- operational notes for the Artnesh production stack

## Live Links

- Deploy panel: https://deploy.artnesh.cloud
- Supabase Studio: https://supabase.artnesh.cloud
- YourSpace app repository: https://github.com/artnesh06/yourspace
- Deploy panel repository: https://github.com/artnesh06/deploy

## Repository Boundary

This repository is for the Deploy panel and infrastructure notes only.

Do not put the YourSpace application source here. The YourSpace application lives in:

```text
/Users/user/Documents/VIBE CODE/YOUR SPACE
```

The local Deploy panel source lives in:

```text
/Users/user/Documents/VIBE CODE/deploy.artnesh/coolify
```

## Notes

Some internal class names, Docker labels, helper images, and proxy names still use
Coolify naming. Those are runtime internals and should not be renamed casually.
Only user-facing branding is customized to Deploy.
