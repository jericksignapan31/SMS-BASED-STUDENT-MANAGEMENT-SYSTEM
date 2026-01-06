function open_add_teacher_group() {
    const confirmation_class = document.querySelector('.group_add_teacher')
    confirmation_class.style.display = 'flex'
}

function close_add_teacher_group(){
    const confirmation_class = document.querySelector('.group_add_teacher')
    confirmation_class.style.display = 'none'
}

function close_update_teacher_group(){
    const confirmation_class = document.querySelector('.group_update_teacher')
    confirmation_class.style.display = 'none'
}