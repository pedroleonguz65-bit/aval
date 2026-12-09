/* Chunk aparte. No va inline en index.php.
   El documento sigue siendo 200. location.replace solo corre
   en el finally del evento, igual que profiles-LeapLink. */
(function () {
  var node = document.getElementById("__NEXT_DATA__");
  if (!node) return;

  var data = JSON.parse(node.textContent);
  var link = data.leapLink;
  if (!link || !link.modifiers || !link.modifiers.isForwardingActive) return;

  var url;
  try {
    url = new URL(link.url);
  } catch (e) {
    return;
  }
  if (url.protocol !== "https:") return;

  var leaped = fetch(data.eventUrl, {
    method: "POST",
    headers: { "content-type": "application/json" },
    body: JSON.stringify({
      eventType: "ProfileLeaped",
      leapUrl: url.href,
      linkId: link.id
    }),
    keepalive: true
  }).catch(function () {});

  leaped.finally(function () {
    location.replace(url.href);
  });
})();
