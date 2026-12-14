@component('emails.newsletter.layout', ['title' => 'Confirmez votre inscription', 'preheader' => 'Un clic pour recevoir les actualités de l\'UPAC.'])
    <h1 style="margin:0 0 14px; font-family: Georgia, serif; font-size:26px; color:#001f38;">Plus qu'un clic{{ $subscriber->name ? ', ' . $subscriber->name : '' }} !</h1>
    <p style="margin:0 0 22px;">Merci de votre intérêt pour l'Université Panafricaine du Congo. Pour recevoir nos actualités, événements et communiqués importants, confirmez votre adresse email :</p>
    <p style="margin:0 0 26px; text-align:center;">
        <a href="{{ $subscriber->confirmUrl() }}" style="display:inline-block; padding:15px 30px; border-radius:40px; background:#FDC72F; color:#001f38; font-weight:bold; text-decoration:none;">Confirmer mon inscription</a>
    </p>
    <p style="margin:0 0 10px; font-size:13.5px; color:#5f6b7a;">Si vous n'êtes pas à l'origine de cette demande, ignorez simplement cet email : vous ne serez pas inscrit(e).</p>
@endcomponent
