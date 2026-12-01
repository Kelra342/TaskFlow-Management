(function () {
    "use strict";

    const KEY = "taskflow.profile.v1";
    const SAVED_NOTICE_KEY = "taskflow.profileSaved";
    const form = document.getElementById("profileForm");
    const avatar = document.getElementById("profileAvatar");
    const heading = document.getElementById("profileHeading");
    const saveButton = document.getElementById("saveProfileButton");

    if (!form || !avatar || !heading || !saveButton) return;

    const fields = {
        name: document.getElementById("name"),
        email: document.getElementById("email"),
        course: document.getElementById("course"),
        section: document.getElementById("section")
    };

    function initials(name) {
        const words = name.trim().split(/\s+/).filter(Boolean);

        if (!words.length) return "";
        if (words.length === 1) return words[0].charAt(0).toUpperCase();

        return (
            words[0].charAt(0) +
            words[words.length - 1].charAt(0)
        ).toUpperCase();
    }

    function readProfile() {
        const stored = localStorage.getItem(KEY);

        if (stored === null) return null;

        const profile = JSON.parse(stored);
        const valid = profile &&
            ["name", "email", "course", "section"].every(
                key => typeof profile[key] === "string"
            );

        if (!valid) {
            throw new Error("Naka-save na profile data ay hindi valid.");
        }

        return profile;
    }

    function showProfile(profile) {
        Object.keys(fields).forEach(key => {
            fields[key].value = profile[key];
        });
        avatar.textContent = initials(profile.name);
        heading.textContent = "My Profile";
        saveButton.textContent = "Save Changes";
    }

    try {
        const profile = readProfile();
        if (profile) {
            showProfile(profile);
        }
    } catch (error) {
        window.alert("Hindi mabasa ang profile data. " + error.message);
    }

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        const profile = {};
        Object.keys(fields).forEach(key => {
            profile[key] = fields[key].value.trim();
        });

        if (Object.values(profile).some(value => !value)) {
            window.alert("Kumpletuhin ang lahat ng profile information.");
            return;
        }

        try {
            localStorage.setItem(KEY, JSON.stringify(profile));
        } catch (error) {
            console.warn("Could not save profile data.", error);
            window.alert("Hindi ma-save ang profile. Check browser storage.");
            return;
        }

        try {
            sessionStorage.setItem(SAVED_NOTICE_KEY, "true");
        } catch (error) {
            console.warn("Could not save the profile confirmation notice.", error);
            window.alert(
                "Na-save ang profile, pero hindi maipapakita ang confirmation sa Dashboard."
            );
        }

        location.href = "dashboard.html";
    });
})();
