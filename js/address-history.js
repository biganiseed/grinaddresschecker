const historyCookie = "grincheck_history";
const addressPattern = /^grin1[qpzry9x8gf2tvdw0s3jn54khce6mua7l]{58}$/;
const addressInput = document.querySelector("#address");
const historyList = document.querySelector("#address-history");

function recentAddresses() {
  const cookie = document.cookie.split("; ").find(value => value.startsWith(historyCookie + "="));
  if (!cookie) return [];
  return cookie.slice(historyCookie.length + 1).split(".").filter(value => addressPattern.test(value));
}

function rememberAddress(address) {
  historyList.hidden = true;
  if (!addressPattern.test(address)) return;

  const addresses = [address, ...recentAddresses().filter(value => value !== address)].slice(0, 10);
  const secure = location.protocol === "https:" ? "; Secure" : "";
  document.cookie = historyCookie + "=" + addresses.join(".") + "; Max-Age=2592000; Path=/; SameSite=Lax" + secure;
}

function showAddressHistory() {
  const buttons = recentAddresses().map(address => {
    const button = document.createElement("button");
    button.type = "button";
    button.className = "list-group-item list-group-item-action text-break";
    button.textContent = address;
    button.addEventListener("click", () => {
      addressInput.value = address;
      addressInput.focus();
      historyList.hidden = true;
    });
    return button;
  });
  historyList.replaceChildren(...buttons);
  historyList.hidden = buttons.length === 0;
}

addressInput.addEventListener("click", showAddressHistory);
addressInput.addEventListener("focus", showAddressHistory);
document.addEventListener("focusin", event => {
  if (event.target !== addressInput && !historyList.contains(event.target)) historyList.hidden = true;
});
document.addEventListener("click", event => {
  if (event.target !== addressInput && !historyList.contains(event.target)) historyList.hidden = true;
});
document.addEventListener("keydown", event => {
  if (event.key === "Escape" && !historyList.hidden) {
    addressInput.focus();
    historyList.hidden = true;
  }
});
