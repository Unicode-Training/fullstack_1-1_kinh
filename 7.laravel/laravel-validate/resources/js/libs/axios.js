import axios from "axios";

export const api = axios.create({
    timeout: 5000,
    // headers: {
    //     'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    // }
})

// api.defaults.withCredentials = true;
// api.defaults.withXSRFToken = true;