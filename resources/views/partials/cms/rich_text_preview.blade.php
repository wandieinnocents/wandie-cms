{{-- Shows stored rich text in a sandboxed frame, so scripts in the content cannot run in the admin session. --}}
<iframe sandbox title="Content preview" srcdoc="{{ $html }}" style="width:100%;min-height:220px;border:1px solid #e9ecef;border-radius:4px;background:#fff;"></iframe>
