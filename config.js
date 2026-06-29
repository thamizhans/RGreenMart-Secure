// Auto-detect base URL dynamically
const pathSegments = window.location.pathname.split("/"); const basePath = pathSegments.length > 1 && pathSegments[1] !== "" && !pathSegments[1].includes(".php") ? "/" + pathSegments[1] : ""; const BASE_URL = window.location.origin + basePath;
