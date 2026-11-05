@props(['comment'])
<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%"
    style="max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);">

    <tr>
        <td style="background-color: #4f46e5; padding: 30px; text-align: center;">
            <h1 style="color: #ffffff; margin: 0; font-size: 22px; font-weight: 700; letter-spacing: -0.5px;">
                New Activity on Subscribed Post
            </h1>
        </td>
    </tr>

    <tr>
        <td style="padding: 32px 28px;">
            <!-- Greeting -->
            <p style="font-size: 16px; color: #374151; margin-top: 0; margin-bottom: 16px; line-height: 1.5;">
                Hello! 👋
            </p>
            <p style="font-size: 15px; color: #4b5563; margin-bottom: 24px; line-height: 1.6;">
                <strong>{{ $comment->user->name ?? $comment->author->name ?? 'Someone' }}</strong> just left a new
                comment on a blog post you are following:
            </p>

            <!-- Blog Post Title Box -->
            <div
                style="background-color: #f9fafb; border-left: 4px solid #4f46e5; border-radius: 4px; padding: 16px 20px; margin-bottom: 24px;">
                <h2 style="margin: 0; font-size: 18px; color: #111827; font-weight: 600;">
                    {{ $blog->title }}
                </h2>
            </div>

            <!-- Comment Highlight Box -->
            <div
                style="background-color: #eff6ff; border: 1px solid #dbeafe; border-radius: 8px; padding: 16px 20px; margin-bottom: 28px;">
                <p
                    style="margin: 0 0 6px 0; font-size: 12px; font-weight: 600; text-transform: uppercase; color: #3b82f6; letter-spacing: 0.5px;">
                    Comment Preview
                </p>
                <p style="margin: 0; font-size: 15px; color: #1e293b; font-style: italic; line-height: 1.5;">
                    "{{ $comment->body }}"
                </p>
            </div>

            <!-- Call to Action Button -->
            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td align="center">
                        <a href="{{ url('/blogs/' . $blog->slug) }}"
                            style="display: inline-block; background-color: #4f46e5; color: #ffffff; text-decoration: none; font-size: 15px; font-weight: 600; padding: 12px 28px; border-radius: 6px; box-shadow: 0 2px 4px rgba(79, 70, 229, 0.25);">
                            View Full Discussion
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Footer -->
    <tr>
        <td style="background-color: #f9fafb; padding: 20px 28px; text-align: center; border-top: 1px solid #e5e7eb;">
            <p style="font-size: 12px; color: #9ca3af; margin: 0; line-height: 1.5;">
                You are receiving this email because you subscribed to updates on this blog post.
            </p>
        </td>
    </tr>

</table>