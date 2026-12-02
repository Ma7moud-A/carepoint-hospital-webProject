const doctorPhotoEndpoint = new URL("../../../backend/api/public/doctor-photo.php", document.currentScript.src);
const doctorPhotoPlaceholder = new URL("../images/doctor-photo-placeholder.svg", document.currentScript.src);

function doctorPhotoSource(path) {
    if (typeof path !== "string" || path !== path.trim() ||
        !/^doctor-photos\/[a-f0-9]{32}\.(jpg|png|webp)$/.test(path)) {
        return doctorPhotoPlaceholder.href;
    }
    return `${doctorPhotoEndpoint.href}?path=${encodeURIComponent(path)}`;
}

function createDoctorPortrait(photoPath) {
    const portrait = document.createElement("img");
    portrait.className = "doctor-portrait";
    portrait.alt = "";
    portrait.width = 72;
    portrait.height = 72;
    portrait.loading = "lazy";
    portrait.addEventListener("error", () => {
        portrait.src = doctorPhotoPlaceholder.href;
    }, { once: true });
    portrait.src = doctorPhotoSource(photoPath);
    return portrait;
}
